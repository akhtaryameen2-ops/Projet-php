<?php
session_start();
$titlte = "Addition";
$nav = "Addition";
 require "./includes/header.php";
if (!isset($_SESSION['historique_additions'])) {
    $_SESSION['historique_additions'] = [];
}
if (isset($_POST['effacer'])) {
    unset($_SESSION['historique_additions']);
    unset($_SESSION['dernier_resultat']);
    $_SESSION['historique_additions'] = [];
    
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
    } else {
        $num1 = (float)$nombre1;
        $num2 = (float)$nombre2;
        $somme = $num1 + $num2;

        $_SESSION['dernier_resultat'] = $somme;
        $_SESSION['historique_additions'][] = "$num1 + $num2 = $somme";
    }
}
?>
<h1>Addition</h1>
<p>Entrez 2 nombres</p>

<form action="./addition.php" method="POST">
    <input type="number" step="any" id="nombre1" name="nombre1" placeholder="Entre le premier nombre" require>

    <input type="number" step="any" id="nombre2" name="nombre2" placeholder="Entre le deuxieme nombre" require>

    <button type="submit">Additionner</button>
</form>

<?php if ($erreur !== null):
    echo $erreur;

endif;
?>

<?php if (isset($_SESSION['dernier_resultat']) && !empty($_SESSION['historique_additions'])): ?>
    Réponse : <?= $_SESSION['dernier_resultat'] ?>
<?php endif; ?>

<?php if (!empty($_SESSION['historique_additions'])): ?>
    <h3>Résultats sauvegardés :</h3>
    <ul>
        <?php foreach ($_SESSION['historique_additions'] as $calcul): ?>
            <li><?= $calcul ?></li>
        <?php endforeach ?>
    </ul>

    <form method="POST" action="">
        <button type="reset" name="effacer" class="btn-clear">Effacer la sauvegarde</button>
    </form>
<?php endif; ?>


<!-- d. Une page Addition avec comme titre Addition qui aura un formulaire qui fera une addition
entre 2 nombres introduis au clavier et qui affichera la réponse. Attention on ne pourra
introduire que des numéros. Je veux que le résultat de l’addition soit sauvegardé. -->