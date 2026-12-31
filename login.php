<?php 
session_start();

$title = "Login";
$nav = "login";

require_once "./config/database.php";

if (isset($_POST["prenom"], $_POST["password"])) {

    $prenom = $_POST["prenom"];
    $password = $_POST["password"];
    
    $requete = $pdo->prepare(
        "SELECT * FROM utilisateurs WHERE prenom = ?"
    );
    $requete->execute([$prenom]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);
    if ($utilisateur && $password === $utilisateur["passeword"]) {
        $_SESSION["connected"] = true;
        $_SESSION["user"] = $utilisateur;

        header("Location: ./profile.php");
        exit;
    }else{
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}
require "includes/header.php";
?>
<form action="" method="post">
<fieldset>
        <legend><h1>Login</h1></legend>
        <label for="name">Prenom :</label><br>
        <input type="name" name="prenom" placeholder="Votre prenom...">
    <br><br>
        <label for="password">Mot de passe :</label><br>
        <input type="password" name="password">
    <br><br>
    <button>Connexion</button>
    </fieldset>
</form>
    <?php
    if (isset($erreur)) {
    echo htmlspecialchars($erreur);
}
    // require "footer.php";
    ?>