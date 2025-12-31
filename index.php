<?php

    session_start();
    require_once 'db.php';
    include_once 'header.php';

    if(empty($_SESSION)){
        include 'users/pageconnexion.php';
    }else{
        
        if(isset($_GET['page'])){
            $page = $_GET['page'];
            switch($page){
                
                case 'tache':
                    include_once 'sidebar.php';
                    include 'tache.php';
                    break;
                case 'admin':
                        include_once 'sidebar.php';
                        include 'users/listeUsers.php';
                    break;
                case 'dashbord':
                    include_once 'sidebar.php';
                    include 'dashbord.php';
                    break;
                case 'deconnexion':
                    session_destroy();
                    include_once 'users/pageconnexion.php';
                    break;
                default:
                    echo "<h2>Page non trouvée</h2>";
                    break;
            }
    }else{
        echo 'introuvable !';
    }
}


?>