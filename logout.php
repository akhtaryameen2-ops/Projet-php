<?php
session_start();
$_SESSION = ['users'];
session_destroy();

header('Location: login.php');
exit;
?>