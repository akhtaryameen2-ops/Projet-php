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
renverra vers la page de login. Ajoute une heure dynamique 

h. (Difficile) Je veux que dans la page de Mon profile, on voit le nombre d’opérations
mathématique que vous avez réussi à faire. C’est-à-dire que si vous faites 4 additions, 2
multiplications, 1 division et 3 soustractions. Il devra afficher un message en disant vous avez
fait 10 opérations mathématique. Attention même si on se déconnecte, quand vous vous
reconnecterez et que vous refaites 3 divisions et 2 multiplications, on verra que vous avez
fait 15 opérations mathématique. Ce sera donc gardez en mémoire. En ligne

j. (Facile) Rajoutez une petite image de profile, visible dans Mon profile. Image de pied

k. (Facile) Affichez le résultat de vos calcules dans un formulaire. Formulaire qui bouge

n. (Très difficile) Je veux pour finir que vous sauvegardez en mémoire TOUTES les opérations
mathématiques que vous avez fait. Et qu’on les voit tous dans Mon Profile sous forme d’un
tableau de 4 colonnes avec comme titres : opérations, nombre 1, nombre 2 et résultat.
Dans opérations vous mettrez le nom de l’opération. Donc pensez à retenir pour chaque
opération le nom de l’opération que vous avez fait. Ensuite pour le nombre de ligne de votre
table ça dépendra bien entendu du nombre d’opération que vous aurez fait.-->