<?php
    session_start();
    $_SESSION['role']='admin';
    $title = "Page d'accueil";
    $nav = "index";
    require "./includes/header.php";
?>