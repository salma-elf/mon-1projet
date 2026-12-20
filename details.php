<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "connexion.php";

if (isset($_GET["id"])&& !empty($_GET["id"])) {
try {
    $sql = "SELECT * from reservation as r INNER JOIN voyage as v on r.idVoyage = v.idVoyage inner join client as c on c.idClient = r.idClient where r.idClient = :idClient and idReservation=:idRes";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':idClient', $_SESSION['user_id']);
    $stmt->bindParam(':idRes',$_GET["id"] );

    $stmt->execute();

    $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de récuperation : " . $e->getMessage());
} }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details de réservation</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
</head>

<body>
    <header class="d-flex justify-content-between bg-primary text-white p-3">
        <div class="fs-3">
            <i class="bi bi-airplane"></i>
            <strong>TravelBook </strong>
        </div>
        <nav class="nav"><a href="#" class="link-light nav-link link-opacity-50-hover ">Acceuil</a>
            <a href="voyages.php" class="link-light nav-link link-opacity-50-hover">Voyages</a>
            <a href="recherche.php" class="link-light nav-link link-opacity-50-hover">Recherche</a>
            <a href="statistiques.php" class="link-light nav-link link-opacity-50-hover">Statistiques</a>
            <a href="mesReservations.php" class="link-light nav-link link-opacity-50-hover">Mes réservations</a>
            <a href="login.php" class="link-light nav-link link-opacity-50-hover">Connexion</a>
        </nav>
    </header>
    <main class=" container mt-3">
        <?php if (!empty($details)) : ?>
            <?php foreach ($details as $d) : ?>
                <div class=" card p-3">
                    <h3>Details du Voyage</h3>
                    <ul>
                        <li>Destination: <?= $d["destination"] ?></li>
                        <li>Description: <?= $d["description"] ?></li>
                        <li>Date de depart: <?= $d["dateDepart"] ?></li>
                        <li>Date de retour: <?= $d["dateRetour"] ?></li>
                        <li>Prix: <?= $d["prix"] ?></li>
                        <li>Places totales: <?= $d["placesTotal"] ?></li>
                        <li>Places disponibles: <?= $d["placesDisponibles"] ?></li>
                    </ul>
                </div>
                <div class=" card p-3 mt-3">
                    <h3>Vos informations personnelles</h3>
                    <ul>
                        <li>Nom: <?= $d["nom"] ?></li>
                        <li>Prenom: <?= $d["prenom"] ?></li>
                        <li>CIN: <?= $d["cin"] ?></li>
                        <li>Email: <?= $d["email"] ?></li>
                        <li>Prix: <?= $d["telephone"] ?></li>
                        <li>Places totales: <?= $d["login"] ?></li>
                    </ul>
                </div>
                <div class=" card p-3 mt-3">
                    <h3>Details de votre reservation</h3>
                    <ul>
                        <li>Destination: <?= $d["destination"] ?></li>
                        <li>Description: <?= $d["description"] ?></li>
                        <li>Date de depart: <?= $d["dateDepart"] ?></li>
                        <li>Date de retour: <?= $d["dateRetour"] ?></li>
                        <li>Prix: <?= $d["prix"] ?></li>
                        <li>Places totales: <?= $d["placesTotal"] ?></li>
                        <li>Places disponibles: <?= $d["placesDisponibles"] ?></li>
                    </ul>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>

</html>