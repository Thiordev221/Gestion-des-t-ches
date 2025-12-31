
<?php
session_start(); // Important : doit être en tout début de fichier
require_once '../db.php';
    if (isset($_POST['submit'])){
        $username = htmlspecialchars($_POST['username']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);


       /* $errors = [];
        if(empty($username)){
            $errors['username'] = 'Champ obligatoire !'; 
        }
        if(empty($email)){
            $errors['email'] = 'Champ obligatoire !'; 
        }
        if(empty($password)){
            $errors['password'] = 'Champ obligatoire !'; 
        }

        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header('location:pageconnexion.php');
        }*/

        $sql = 'INSERT INTO  users (username, email, password_hash, role) VALUES(:username,:email,:password,:role)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':username'=>$username,
            ':email'=>$email,
            ':password'=>$password,
            ':role'=>'user'
        ));


        if ($stmt->rowCount() > 0) {
            // Récupérer l'ID inséré et enregistrer les infos en session
            $lastId = $pdo->lastInsertId();
            $_SESSION['id'] = $lastId;
            $_SESSION['username'] = $username;
            $_SESSION['email']    = $email;
            $_SESSION['role']     = 'user';

            header('Location: ../index.php?page=deconnexion');
            exit();
        }

    }

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSCRIPTION</title>
    <link rel="stylesheet" href="../bootstrap.min.css">
    <style>
        body { min-height: 100vh; background: linear-gradient(to bottom, #e5e7eb, #d1d5db); }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">

    <form action="" method="post" class="card p-4 p-md-5 shadow-sm w-100" style="max-width:28rem;">

        <h2 class="h4 text-center text-dark mb-3 fw-bold">INSCRIPTION</h2>
        <p class="small text-muted text-center mb-4">Creer votre compte</p>

        <label for="username" class="form-label fw-semibold mb-1">Nom d'utilisateur</label>
        <input type="text" name="username" id="username" class="form-control mb-3" placeholder="Votre nom d'utilisateur" required>

        <label for="email" class="form-label fw-semibold mb-1">Email</label>
        <input type="email" name="email" id="email" class="form-control mb-3" placeholder="Votre email" required>

        <label for="password" class="form-label fw-semibold mb-1">Mot de passe</label>
        <input type="password" name="password" id="password" class="form-control mb-4" placeholder="Votre mot de passe" required>

        <div class="d-flex justify-content-center gap-4">
            <button type="submit" name="submit" class="btn btn-primary w-100">Creer</button>
            <a href="../index.php?page=deconnexion" class="btn btn-danger w-100">Annuler</a>
        </div>
    </form>

</body>
</html>