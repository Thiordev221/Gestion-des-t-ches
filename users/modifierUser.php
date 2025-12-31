<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../db.php';

$error = '';

// Récupérer l'ID (GET pour affichage, POST pour envoi)
$id = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);
if (!$id) {
    header('Location: ../index.php?page=admin');
    exit();
}

// Vérifier les droits : admin ou modification de son propre compte
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['id'] !== $id)) {
    $error = 'Accès refusé.';
}

// Traitement du POST (mise à jour)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $role = (isset($_POST['role']) && $_SESSION['role'] === 'admin') ? $_POST['role'] : 'user';
    $password = trim($_POST['password']);

    try {
        if ($password !== '') {
            $sql = 'UPDATE users SET username=:username, email=:email, password_hash=:password, role=:role WHERE id=:id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $password,
                ':role' => $role,
                ':id' => $id
            ]);
        } else {
            $sql = 'UPDATE users SET username=:username, email=:email, role=:role WHERE id=:id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':role' => $role,
                ':id' => $id
            ]);
        }

        header('Location: ../index.php?page=admin');
        exit();

    } catch (Exception $e) {
        $error = 'Erreur lors de la mise à jour : ' . $e->getMessage();
    }
}

// Récupérer les données à afficher
try {
    $stmt = $pdo->prepare('SELECT id, username, email, role FROM users WHERE id=:id');
    $stmt->execute([':id' => $id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        header('Location: ../index.php?page=admin');
        exit();
    }
} catch (Exception $e) {
    $error = 'Erreur : ' . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Modifier utilisateur</title>
    <link rel="stylesheet" href="../bootstrap.min.css">
    <style>body{background:#f6f9fc;min-height:100vh}</style>
</head>
<body class="d-flex align-items-center justify-content-center py-5">
    <div class="container" style="max-width:720px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="h5">Modifier l'utilisateur</h3>
                <?php if ($error): ?>
                    <div class="alert alert-danger mt-3"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post" class="mt-3">
                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

                    <div class="mb-3">
                        <label class="form-label">Nom d'utilisateur</label>
                        <input type="text" name="username" class="form-control" required value="<?php echo htmlspecialchars($user['username']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nouveau mot de passe <small class="text-muted">(laisser vide pour ne pas changer)</small></label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <select name="role" class="form-select">
                            <option value="user" <?php echo ($user['role']==='user')? 'selected':''; ?>>User</option>
                            <option value="admin" <?php echo ($user['role']==='admin')? 'selected':''; ?>>Admin</option>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Enregistrer</button>
                        <a href="../index.php?page=admin" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
