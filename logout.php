<?php
session_start();
$_SESSION = [];
session_destroy();
$title = "Logout";
$nav = "logout";
header('Location: ./login.php');
exit;
?>