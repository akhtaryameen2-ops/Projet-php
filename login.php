<?php 
$title = "Login";
$nav = "login";
require "header.php";
if (isset($_POST["email"], $_POST["password"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    session_start();
    foreach ($_SESSION["users"] as $user) {

        if ($email === $user["email"] && $password === $user["password"]) {
            $_SESSION['connected'] = true;
            $_SESSION["user"] = $user;
                header('Location: ./profile.php' );
                exit;
        }
    }
    echo "mots de passe ou identifiant incorrecte";
}
?>
<form action="" method="post">
<fieldset style="width: 200px; margin : auto">
        <legend><h1>Login</h1></legend>
        <label for="email">E-mail :</label><br>
        <input type="email" name="email" placeholder="exemple@hotmail.Com">
    <br><br>
        <label for="password">Mot de passe :</label><br>
        <input type="password" name="password">
    <br><br>
    <button>Envoyer</button>
    </fieldset>
</form>
    <?php
    require "footer.php";
    ?>