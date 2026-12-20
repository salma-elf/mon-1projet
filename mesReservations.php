<?php
session_start();

// page protgée
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "connexion.php";

try {
    $sql = "SELECT * from reservation as r INNER JOIN voyage as v on r.idVoyage = v.idVoyage where r.idClient = :idClient";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':idClient',$_SESSION['user_id']);

    $stmt->execute();

    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de récuperation : " . $e->getMessage());
}

// var_dump($reservations);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes réservations</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
</head>

<body>
    <header class="bg-primary p-4 text-center text-light">
        <h1 class="fw-bold"><i class="bi bi-journal-check"></i> Mes Réservations</h1>
        <p class="fs-5 mt-3">Consultez et gérez vos réservations de voyages</p>
    </header>
    <main class="container border shadow w-75 mt-3 p-3 rounded-4">
        <table class=" table table-bordered table-hover table-responsive">
            <thead>
                <tr>
                    <th>Destination</th>
                    <th>Date réservation</th>
                    <th>Nombre de personnes</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reservations)) : ?>
                    <?php foreach ($reservations as $r) : ?>
                        <tr>
                            <td><?= $r["destination"] ?></td>
                            <td><?= $r["dateReservation"] ?></td>
                            <td><?= $r["nbPersonnes"] ?></td>
                            <td class=" text-center"><a href="delete.php?id=<?= $r["idReservation"] ?>" class=" btn btn-danger">Annuler</a>
                        <a href="details.php?id=<?= $r["idReservation"] ?>" class=" btn btn-secondary ms-3">Afficher plus de details</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <td colspan="4" class="text-center py-4 text-muted">
                        Aucune réservation effectuée pour le moment !
                    </td>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>

</html>