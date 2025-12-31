<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'db.php';

// 1. AJOUTER
if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    $titre = htmlspecialchars($_POST['titre']);
    $description = htmlspecialchars($_POST['description']);
    $etat = htmlspecialchars($_POST['etat']);
    if(empty($_SESSION['id'])){
        header("Location: index.php?page=tache");
        exit;
    }
    $sql = 'INSERT INTO tache (titre, description, etat, user_id) VALUES (:titre, :description, :etat, :user_id)';
    $stmt = $pdo->prepare($sql);
    $resultat = $stmt->execute([
        ':titre' => $titre,
        ':description' => $description,
        ':etat' => $etat,
        ':user_id' => $_SESSION['id']
    ]);

    if($resultat){

        header("Location: index.php?page=tache");
    }
    exit;
}

// 2. SUPPRIMER
if (isset($_GET['supprimer'])) {
    
    $id = $_GET['supprimer'];

    $sql = 'DELETE FROM tache WHERE id=?';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam('i', $id);
    $stmt->execute([$id]);

    header("Location: index.php?page=tache");
    exit;
}

// 3. RÉCUPÉRER POUR MODIFIER
$tache_a_modifier = null;

if (isset($_GET['modifier'])) {
    $id = $_GET['modifier'];

    $sql = 'SELECT id, titre, description, etat FROM tache WHERE id=:id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id'=>$id]);

    $tache_a_modifier = $stmt->fetch(PDO::FETCH_ASSOC);
}

// 4. MODIFIER
if (isset($_POST['action']) && $_POST['action'] === 'modifier') {

    $id = htmlspecialchars($_POST['id']);
    $titre = htmlspecialchars($_POST['titre']);
    $description = htmlspecialchars($_POST['description']);
    $etat = htmlspecialchars($_POST['etat']);
    $sql = 'UPDATE tache SET titre=:titre, description=:description, etat=:etat WHERE id=:id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titre' => $titre,
        ':description' => $description,
        ':etat' => $etat,
        ':id' => $id
    ]);

    

    header("Location: index.php?page=tache");
    exit;
}

// 5. RÉCUPÉRER LISTE DES TACHES
$taches = [];
if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'){
    $sql = ("SELECT * FROM tache ORDER BY date_creation DESC");
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
}else if(isset($_SESSION['role']) && $_SESSION['role'] === 'user'){
    $sql = ("SELECT * FROM tache WHERE user_id=:user_id ORDER BY date_creation DESC");
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $_SESSION['id']]);
    $taches = $stmt->fetchAll(PDO::FETCH_ASSOC);

}