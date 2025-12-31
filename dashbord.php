<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

// Access: require login
if (empty($_SESSION)) {
	header('Location: index.php');
	exit();
}

// Restrict dashboard to admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
	// Simple forbidden response
	echo '<div class="content-with-sidebar py-5"><div class="container"><div class="alert alert-danger">Accès refusé — vous devez être administrateur pour voir le tableau de bord.</div></div></div>';
	exit();
}

// Aggregates
$totals = [
	'users' => 0,
	'tasks' => 0,
	'completed' => 0,
	'in_progress' => 0
];
$topUsers = [];
$recentTasks = [];

try {
	// total users
	$stmt = $pdo->query('SELECT COUNT(*) AS cnt FROM users');
	$row = $stmt->fetch(PDO::FETCH_ASSOC);
	$totals['users'] = $row ? intval($row['cnt']) : 0;

	// total tasks
	$stmt = $pdo->query('SELECT COUNT(*) AS cnt FROM tache');
	$row = $stmt->fetch(PDO::FETCH_ASSOC);
	$totals['tasks'] = $row ? intval($row['cnt']) : 0;

	// tasks by status
	$stmt = $pdo->query("SELECT etat, COUNT(*) AS cnt FROM tache GROUP BY etat");
	$statusCounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
	foreach ($statusCounts as $s) {
		if ($s['etat'] === 'TERMINE') $totals['completed'] = intval($s['cnt']);
		else $totals['in_progress'] += intval($s['cnt']);
	}

	// top users by task count (join)
	$stmt = $pdo->query('SELECT u.username, COUNT(t.id) as cnt FROM users u LEFT JOIN tache t ON u.id = t.user_id GROUP BY u.id ORDER BY cnt DESC LIMIT 5');
	$topUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

	// recent tasks
	$stmt = $pdo->query('SELECT t.id, t.titre, t.etat, t.date_creation, u.username FROM tache t LEFT JOIN users u ON u.id = t.user_id ORDER BY t.date_creation DESC LIMIT 10');
	$recentTasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
	// keep defaults on error
}

// Prepare data for charts
$statusLabels = [];
$statusData = [];
foreach ($statusCounts ?? [] as $s) { $statusLabels[] = $s['etat']; $statusData[] = intval($s['cnt']); }

$topLabels = array_column($topUsers, 'username');
$topData = array_map(function($r){ return intval($r['cnt']); }, $topUsers);

?>

 <style>
        /* Décaler le contenu quand la sidebar fixe est présente */
        .content-with-sidebar { margin-left: 0; }
        @media (min-width: 768px) {
            .content-with-sidebar { margin-left: 260px; }
        }
    </style> 
<!-- Dashboard (Bootstrap + Chart.js) -->
<div class="content-with-sidebar py-4">
	<div class="container">
		<div class="d-flex justify-content-between align-items-center mb-4">
			<div>
				<h2 class="h5 mb-0">Tableau de bord</h2>
				<small class="text-muted">Résumé des utilisateurs et des tâches</small>
			</div>
			<div>
				<a href="index.php?page=tache" class="btn btn-sm btn-outline-primary">Voir les tâches</a>
			</div>
		</div>

		<div class="row g-3 mb-4">
			<div class="col-6 col-md-3">
				<div class="card shadow-sm p-3">
					<div class="d-flex align-items-center">
						<div class="me-3 bg-light rounded p-2">
							👥
						</div>
						<div>
							<div class="small text-muted">Utilisateurs</div>
							<div class="h5 mb-0"><?php echo $totals['users']; ?></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="card shadow-sm p-3">
					<div class="d-flex align-items-center">
						<div class="me-3 bg-light rounded p-2">🗒️</div>
						<div>
							<div class="small text-muted">Tâches</div>
							<div class="h5 mb-0"><?php echo $totals['tasks']; ?></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="card shadow-sm p-3">
					<div class="d-flex align-items-center">
						<div class="me-3 bg-light rounded p-2">✅</div>
						<div>
							<div class="small text-muted">Terminées</div>
							<div class="h5 mb-0"><?php echo $totals['completed']; ?></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="card shadow-sm p-3">
					<div class="d-flex align-items-center">
						<div class="me-3 bg-light rounded p-2">⌛</div>
						<div>
							<div class="small text-muted">En cours</div>
							<div class="h5 mb-0"><?php echo $totals['in_progress']; ?></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row g-4">
			<div class="col-12 col-lg-6">
				<div class="card shadow-sm p-3 h-100">
					<h6 class="mb-3">Répartition des statuts</h6>
					<canvas id="statusChart" height="220"></canvas>
				</div>
			</div>
			<div class="col-12 col-lg-6">
				<div class="card shadow-sm p-3 h-100">
					<h6 class="mb-3">Top utilisateurs (par nombre de tâches)</h6>
					<canvas id="topUsersChart" height="220"></canvas>
				</div>
			</div>
		</div>

		<div class="row mt-4">
			<div class="col-12">
				<div class="card shadow-sm">
					<div class="card-body">
						<h6 class="card-title mb-3">Tâches récentes</h6>
						<div class="table-responsive">
							<table class="table table-sm align-middle">
								<thead class="table-light">
									<tr>
										<th>#</th>
										<th>Titre</th>
										<th>Utilisateur</th>
										<th>Statut</th>
										<th>Date</th>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($recentTasks)): foreach($recentTasks as $r): ?>
									<tr>
										<td><?php echo htmlspecialchars($r['id']); ?></td>
										<td><?php echo htmlspecialchars($r['titre']); ?></td>
										<td><?php echo htmlspecialchars($r['username'] ?? ''); ?></td>
										<td><?php echo htmlspecialchars($r['etat']); ?></td>
										<td><?php echo htmlspecialchars($r['date_creation']); ?></td>
									</tr>
									<?php endforeach; else: ?>
									<tr><td colspan="5" class="text-center text-muted">Aucune tâche récente.</td></tr>
									<?php endif; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
	(function(){
		const statusLabels = <?php echo json_encode($statusLabels ?: ['EN_COURS','TERMINE']); ?>;
		const statusData = <?php echo json_encode($statusData ?: [($totals['in_progress']),($totals['completed'])]); ?>;

		const topLabels = <?php echo json_encode($topLabels ?: []); ?>;
		const topData = <?php echo json_encode($topData ?: []); ?>;

		const ctx1 = document.getElementById('statusChart');
		if (ctx1) {
			new Chart(ctx1, {
				type: 'doughnut',
				data: { labels: statusLabels, datasets: [{ data: statusData, backgroundColor: ['#f6c23e','#1cc88a','#36b9cc','#4e73df'] }] },
				options: { plugins: { legend: { position: 'bottom' } } }
			});
		}

		const ctx2 = document.getElementById('topUsersChart');
		if (ctx2) {
			new Chart(ctx2, {
				type: 'bar',
				data: { labels: topLabels, datasets: [{ label: 'Tâches', data: topData, backgroundColor: '#4e73df' }] },
				options: { indexAxis: 'y', scales: { x: { beginAtZero: true } }, plugins: { legend: { display: false } } }
			});
		}
	})();
</script>
