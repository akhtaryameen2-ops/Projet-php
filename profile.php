<?php
session_start();
if (!isset($_SESSION["connected"]) || $_SESSION["connected"] !== true) {
   header("Location: login.php");
   exit;
   
}
$title = "Profile";
$nav = "profile";
require_once "./config/database.php";
$requete = $pdo->prepare("
    SELECT o.*
    FROM  historique_permanent o
    WHERE o.utilisateur_id = ?
    AND o.operation IN ('addition', 'soustraction', 'multiplication', 'division')
    AND o.id = (
        SELECT MAX(o2.id)
        FROM historique_permanent o2
        WHERE o2.utilisateur_id = o.utilisateur_id
        AND o2.operation = o.operation
    )
");

$requete->execute([$_SESSION["user"]["id"]]);
$dernieres_operations = $requete->fetchAll(PDO::FETCH_ASSOC);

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


<h3>Derniers résultats</h3>
<?php

if (!empty($dernieres_operations)) {
    foreach ($dernieres_operations as $operation) {
    $signe = null;
    if ($operation["operation"] === "addition") {
    $signe = " + ";
}elseif ($operation["operation"] === "soustraction") {
    $signe = " - ";
}elseif ($operation["operation"] === "multiplication") {
    $signe = " x ";
}elseif ($operation["operation"] === "division") {
    $signe = " / ";
}
    echo htmlspecialchars($operation["operation"])." : ".htmlspecialchars((string)$operation["nombre1"]).$signe.htmlspecialchars((string)$operation["nombre2"])." = ".htmlspecialchars((string)$operation["resultat"]); 
    ?> <br>
    
<?php

}
}else {
    echo"Aucune opération effectuée";
}


$requete = $pdo->prepare("
    SELECT * FROM historique_permanent
    WHERE utilisateur_id = ?
    ORDER BY id DESC
");

$requete->execute([$_SESSION["user"]["id"]]);

$historique = $requete->fetchAll(PDO::FETCH_ASSOC);
if (empty($historique)) {
    echo "Pas d'historique";
}else {
?>
<h3>Historique complet</h3>
<table>
    
    <thead>
        <tr>
            <th>Opération</th>
            <th>Nombre 1</th>
            <th>Nombre 2</th>
            <th>Résultat</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($historique as $operation): ?> 
            
        <tr>
            <td><?=  htmlspecialchars($operation["operation"]);?></td>
            <td><?=  htmlspecialchars($operation["nombre1"]);?></td>
            <td><?=  htmlspecialchars($operation["nombre2"]);?></td>
            <td><?= htmlspecialchars($operation["resultat"]);?></td>
        </tr>

        <?php endforeach; ?>
    </tbody>
</table>
<?php } ?>

<!-- h. Une page Mon profile qui aura comme titre Mon Profile, qui si vous êtes connecté il vous
dira bienvenu votre prénom dans votre page de profile. Si vous n’êtes pas connecté il vous
renverra vers la page de login. Ajoute une heure dynamique -->