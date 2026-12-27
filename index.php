<?php
    session_start();
    $_SESSION['role']='admin';
    $title = "Page d'accueil";
    $nav = "index";
    require_once "./config/database.php";
    require "./includes/header.php";
?>
<main>
    <h1>HOME</h1>

    <div class="card">
        <div class="top">
            <img src="" alt="">
        </div>
        <div class="bot">
            <h2>sous-titre</h2>
            <p>descriptions</p>
        </div>
    </div>
    <?php
    echo "Yameen";
    ?>
</main>
<!-- a. Une Page d’accueil avec comme titre Home avec une image, un titre et une petite
description. (N’importe quel sujet) -->