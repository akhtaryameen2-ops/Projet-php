<?php 

require_once "./config/database.php";

// $requete = $pdo->query("SELECT * FROM utilisateurs");
// $utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);

// foreach ($utilisateurs as $value) {
//     echo"Prenom :". $value["prenom"];
// }

$requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$requete->execute([1]);
$utilisateurs = $requete->fetch(PDO::FETCH_ASSOC);

echo "Prénom : " . $utilisateurs["prenom"];