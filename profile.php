<?php
session_start();
if (!isset($_SESSION["connected"]) || $_SESSION["connected"] !== true) {
   header("Location: login.php");
   exit;
   
}
$title = "Profile";
$nav = "profile";
require_once "./config/database.php";
require "./includes/header.php";
?>
<h2>Bienvenue <?=  htmlspecialchars($_SESSION["user"]["prenom"]) ?> !</h2>
<p>Voici ton espace personnel.</p>

<h3>Informations personnelles</h3>
<ul>
    <li>Identifiant : <?= htmlspecialchars((string)$_SESSION["user"]["id"]) ?></li>
    <li>Prénom : <?= htmlspecialchars($_SESSION["user"]["prenom"]) ?></li>
</ul>


<?php 
$requete = $pdo->prepare("SELECT * FROM statistiques WHERE utilisateur_id =?");
$requete->execute([$_SESSION["user"]["id"]]);
$total_operations = $requete->fetch(PDO::FETCH_ASSOC);
?>
<?=  htmlspecialchars($total_operations["total_operations"])?>
<p>Opérations mathématiques effectuées au total</p>