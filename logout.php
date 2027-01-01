<?php
session_start();
require_once "./config/database.php";
if (isset($_SESSION["connected"]) && $_SESSION["connected"] === true) {
   $requete = $pdo->prepare("DELETE FROM operations WHERE utilisateur_id =?");
    $requete->execute([$_SESSION["user"]["id"]]); 
}

$_SESSION = [];
session_destroy();
$title = "Logout";
$nav = "logout";
header('Location: ./login.php');
exit;
?>

<!-- j. Une page Logout pour vous déconnecter. Elle supprimera les h1 de chaque page.
Pour chacune des pages il faut un onglet bien entendu qui soit en surbrillance quand on est dessus
sauf pour Logout, il faudrait un footer avec 3 onglets : Home, Debug et Reset. 

a. Quand on est connecté on ne doit pas voir l’onglet Login mais Logout. Et quand on n’est pas
connecté on ne doit pas voir Logout mais Login. Faire apparaitre un cœur

c. Quand vous vous déconnectez il faut supprimer uniquement les opérations faites.-->