

<?php
require_once __DIR__ . '/../db.php';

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

        $sql = 'SELECT id, username, email, password_hash, role FROM users WHERE username = :username AND email = :email AND password_hash = :password';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            ':username'=>$username,
            ':email'=>$email,
            ':password'=>$password
        ));


        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // On sauvegarde les infos de l'utilisateur dans la session
            $_SESSION['id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'];

            header('Location: index.php?page=tache');
            exit();
        } else {
            echo "Identifiants incorrects.";
        }

    }

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="../bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(to bottom, #e5e7eb, #d1d5db); }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">

    <form action="" method="post" class="card p-4 p-md-5 shadow-sm w-100" style="max-width:28rem;">

        <h2 class="h4 text-center text-dark mb-3 fw-bold">Connexion</h2>
        <p class="small text-muted text-center mb-4">Connectez-vous à votre compte</p>

        <label for="username" class="form-label fw-semibold mb-1">Nom d'utilisateur</label>
        <input type="text" name="username" id="username" class="form-control mb-3" placeholder="Votre nom d'utilisateur" required>

        <label for="email" class="form-label fw-semibold mb-1">Email</label>
        <input type="email" name="email" id="email" class="form-control mb-3" placeholder="Votre email" required>

        <label for="password" class="form-label fw-semibold mb-1">Mot de passe</label>
        <input type="password" name="password" id="password" class="form-control mb-4" placeholder="Votre mot de passe" required>

        <button type="submit" name="submit" class="btn btn-primary w-100">Se connecter</button>

        <p class="text-center mt-3 small text-muted">
            <a href="users/inscription.php" class="text-primary">Creer Compte</a>
        </p>

    </form>

</body>
</html>
