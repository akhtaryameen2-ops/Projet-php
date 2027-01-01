<?php
session_start();
require_once "./config/database.php";
if (!isset($_SESSION["connected"]) || $_SESSION["connected"] !== true) {
    header("Location: login.php");
    exit;
}


$title = "Division";
$nav = "division";



if (isset($_POST['effacer'])) {   
$requete = $pdo->prepare("DELETE FROM operations WHERE utilisateur_id =?");
$requete->execute([$_SESSION["user"]["id"]]);  
}

$erreur = null;
$nombre1 = '';
$nombre2 = '';
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['effacer'])) {
    $nombre1 = trim($_POST['nombre1'] ?? '');
    $nombre2 = trim($_POST['nombre2'] ?? '');
    if ($nombre1 === '' || $nombre2 === '') {
        $erreur = "Veuillez obligatoirement remplir les deux champs.";
    } elseif (!is_numeric($nombre1) || !is_numeric($nombre2)) {
        $erreur = "Erreur : vous ne pouvez introduire que des numéros.";
    } elseif ((float)$nombre2 == 0) {
        $erreur = "Erreur : vous ne pouvez pas diviser par 0.";
    }
    else {
        $num1 = (float)$nombre1;
        $num2 = (float)$nombre2;
        $resultat = $num1 / $num2;

        $requete = $pdo->prepare("INSERT INTO operations(utilisateur_id,operation,nombre1,nombre2,resultat) VALUES(?,?,?,?,?)");
        $requete->execute([$_SESSION["user"]["id"], "division",$num1,$num2,$resultat]);

        $requete = $pdo->prepare("INSERT INTO historique_permanent(utilisateur_id,operation,nombre1,nombre2,resultat) VALUES(?,?,?,?,?)");
        
        $requete->execute([$_SESSION["user"]["id"], "division",$num1,$num2,$resultat]);

        $requete = $pdo->prepare("UPDATE statistiques
        SET total_operations = total_operations + 1
        WHERE utilisateur_id = ?");
        $requete->execute([$_SESSION["user"]["id"]]);
    }
}
require "./includes/header.php";
?>
<h1>Division</h1>
<p>Entrez 2 nombres</p>

<form action="" method="POST">
    <input type="number" step="any" id="nombre1" name="nombre1" placeholder="Entre le premier nombre" required>

    <input type="number" step="any" id="nombre2" name="nombre2" placeholder="Entre le deuxieme nombre" required>

    <button type="submit">Division</button>
</form>

<?php if ($erreur !== null):
    echo $erreur;

endif;
 $requete = $pdo->prepare("SELECT * FROM operations WHERE utilisateur_id =?");
$requete->execute([$_SESSION["user"]["id"]]);
$historique = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<ul>
<?php foreach ($historique as $value) : ?> 
    <li>
        <?=  htmlspecialchars($value["nombre1"]) ?>
        :
        <?=  htmlspecialchars($value["nombre2"]) ?>
        =
        <?=  htmlspecialchars($value["resultat"]) ?>
    </li>
    <?php endforeach; ?>
</ul>
<?php if (!empty($historique)): ?>
    <form method="POST" action="">
        <button type="submit" name="effacer" class="btn-clear">Effacer la sauvegarde</button>
    </form>
<?php endif; ?>

<?php 
// $cpt = 0;
// while ($cpt != 1) {
//     echo "Je suis une boucle infinie";
// }
?>
<!-- f. Une page Division avec comme titre Division qui aura un formulaire qui fera une division
entre 2 nombres introduis au clavier et qui affichera la réponse. Attention on ne pourra
introduire que des numéros. ATTENTION si vous introduisez 0 en tant que diviseur, il doit
vous afficher un message comme quoi vous ne pouvez pas faire une division par 0. Je veux
que le résultat de la division soit sauvegardé. Mettez une boucle infini caché 

b. (Difficile) Je veux que vous reteniez en mémoire pour chaque opération mathématique, les
2 nombres que vous aurez introduit et le résultat. Et que quand vous faites une addition
et/ou une soustraction et/ou une division et/ou une multiplication. On voit dans votre page
de profile ces résultats avec comme titre à chaque fois : en rose
Exemple : Votre dernière division faite, est : nb1 divisé par nb2 donne résultat. Etc…

g. (Difficile) Je veux que quand vous n’êtes pas connecté, même si vous tapez dans votre
navigateur le chemin vers une page de calcule, exemple localhost/coursphp/addition.php, il
vous renvoie vers la page de login. Et il dit le monde est méchant

m. (Facile) Pour chaque page d’opération mathématique je veux une petite image représentant
le signe de l’opération entre les 2 formulaires des nombres à introduire. Et une image du
signe égale entre le deuxième formulaire et le formulaire résultat. Rajoute Quito-->