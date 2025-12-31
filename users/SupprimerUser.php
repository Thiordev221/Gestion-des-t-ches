<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: ../index.php?page=admin');
    exit();
}

// Autorisation : admin ou suppression de son propre compte
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['id'] !== $id)) {
    header('Location: ../index.php?page=admin');
    exit();
}

try {

    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);

    // Si utilisateur supprime son propre compte, déconnecter
    if (isset($_SESSION['id']) && $_SESSION['id'] == $id) {
        session_unset();
        session_destroy();
        header('Location: ../index.php');
        exit();
    }

    header('Location: ../index.php?page=admin');
    exit();

} catch (Exception $e) {
    // En cas d'erreur, rediriger vers la liste (on peut améliorer)
    header('Location: ../index.php?page=admin');
    exit();
}
