<?php 
$host = "localhost";
$dbname = "travelbook";
$user = "";
$password = "";

// $user = "travel_user";
// $password = "MotDePasse123!";

try {
    $pdo = new PDO ("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "connexion reussite !";
} catch (PDOException $e) {
    die("Erreur de connexion : ".$e->getMessage());
}
?>