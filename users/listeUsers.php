<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../db.php';

// Récupération des utilisateurs
try {
    $stmt = $pdo->query('SELECT id, username, email, role FROM users ORDER BY id ASC');
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $users = [];
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
    <link rel="stylesheet" href="../bootstrap.min.css">
    <style>
        body { min-height:100vh; background: linear-gradient(180deg,#f8fafc,#eef2f6); }
        .card { border-radius: .8rem; }
        .content-with-sidebar { margin-left: 0; }
        @media (min-width: 768px) { .content-with-sidebar { margin-left: 260px; } }
    </style>
</head>
<body class="py-5">
    <main class="content-with-sidebar">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h4 mb-0">Liste des utilisateurs</h1>
                <small class="text-muted">Gestion simple des comptes</small>
            </div>
            <div>
                <a href="users/ajouterUser.php" class="btn btn-primary">Nouvel utilisateur</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Nom d'utilisateur</th>
                                <th scope="col">Email</th>
                                <th scope="col">Rôle</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <th scope="row"><?php echo htmlspecialchars($user['id']); ?></th>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                                    <td class="text-end">
                                        <a href="users/modifierUser.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-secondary me-2">Éditer</a>
                                        <a href="users/SupprimerUser.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Confirmer la suppression de cet utilisateur ?');">Supprimer</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Aucun utilisateur trouvé.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>
    </main>
</body>
</html>
