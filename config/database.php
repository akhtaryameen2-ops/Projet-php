<?php

$host = "localhost";
$dbname = "projetdevacance";
$username = "root";
$password = "";
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {

    $pdo = new PDO($dsn, $username, $password);

    echo "Connexion réussie !";?>
    <br>
<?php

} catch (PDOException $e) {

    
    echo "Erreur : ". $e->getMessage();

}

?>