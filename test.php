<?php 

require_once "./config/database.php";

$requete = $pdo->query("SELECT * FROM utilisateurs");
$utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);

foreach ($utilisateurs as $value) {
    foreach ($value as $values) {
        echo $values."\n";
    }
}