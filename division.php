<?php
session_start();
$titlte = "Division";
$nav = "Division";
 require "./includes/header.php";
if (!isset($_SESSION['historique_division'])) {
    $_SESSION['historique_division'] = [];
}
if (isset($_POST['effacer'])) {
    unset($_SESSION['historique_division']);
    unset($_SESSION['dernier_resultat']);
    $_SESSION['historique_division'] = [];
    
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
    }else {
        $num1 = (float)$nombre1;
        $num2 = (float)$nombre2;
        if ($num2 === 0) {
            $erreur = "Vous pouvez pas faire de division par 0";
        }else {
            $somme = $num1 / $num2;
            $_SESSION['dernier_resultat'] = $somme;
            $_SESSION['historique_division'][] = "$num1 / $num2 = $somme";
        }
        
        
    }
}
?>
<h1>Division</h1>
<p>Entrez 2 nombres</p>

<form action="./division.php" method="POST">
    <input type="number" step="any" id="nombre1" name="nombre1" placeholder="Entre le premier nombre" require>

    <input type="number" step="any" id="nombre2" name="nombre2" placeholder="Entre le deuxieme nombre" require>

    <button type="submit">Division</button>
</form>

<?php if ($erreur !== null):
    echo $erreur;

endif;
?>

<?php if (isset($_SESSION['dernier_resultat']) && !empty($_SESSION['historique_division'])): ?>
    Réponse : <?= $_SESSION['dernier_resultat'] ?>
<?php endif; ?>

<?php if (!empty($_SESSION['historique_division'])): ?>
    <h3>Résultats sauvegardés :</h3>
    <ul>
        <?php foreach ($_SESSION['historique_division'] as $calcul): ?>
            <li><?= $calcul ?></li>
        <?php endforeach ?>
    </ul>

    <form method="POST" action="">
        <button type="reset" name="effacer" id="effacer" class="btn-clear">Effacer la sauvegarde</button>
    </form>
<?php endif; ?>

<!-- f. Une page Division avec comme titre Division qui aura un formulaire qui fera une division
entre 2 nombres introduis au clavier et qui affichera la réponse. Attention on ne pourra
introduire que des numéros. ATTENTION si vous introduisez 0 en tant que diviseur, il doit
vous afficher un message comme quoi vous ne pouvez pas faire une division par 0. Je veux
que le résultat de la division soit sauvegardé. Mettez une boucle infini caché -->