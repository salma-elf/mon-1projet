<?php
require_once "connexion.php";

try {
    // count voyage
    $sqlVoyage = "SELECT COUNT(*) as nb_voyage FROM voyage";

    $stmt1 = $pdo->prepare($sqlVoyage);

    $stmt1->execute();

    $voyages = $stmt1->fetch(PDO::FETCH_ASSOC);
    //var_dump($voyages);

    // count client
    $sqlclient = "SELECT COUNT(*) as nb_client  FROM client";

    $stmt2 = $pdo->prepare($sqlclient);

    $stmt2->execute();

    $clients = $stmt2->fetch(PDO::FETCH_ASSOC);
    //var_dump($clients);

    //count reservations
    $sqlreserve = "SELECT COUNT(*) as nb_reserv FROM reservation";

    $stmt3 = $pdo->prepare($sqlreserve);

    $stmt3->execute();

    $reservations = $stmt3->fetch(PDO::FETCH_ASSOC);
    //var_dump($reservations);
} catch (PDOException $e) {
    die("Erreur de récuperation : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <header class="text-center p-5 bg-primary text-light">
        <h1>
            <i class="bi bi-reception-4"></i> Statistiques
        </h1>
        <p class="fs-5">Vue globale de l'activité de la plateforme</p>
    </header>
    <main class="container text-center p-5">
        <div class="row mt-5">
            <div class="col-4">
                <article class="card p-3 rounded-4 shadow">
                    <i class="bi bi-airplane-fill fs-1 text-primary"></i>
                    
                        <h1 class="text-success"><?= $voyages["nb_voyage"] ?></h1>
                    
                    <p>Nombre total de voyages</p>
                </article>
            </div>
            <div class="col-4">
                <article class="card p-3 rounded-4 shadow">
                    <i class="bi bi-people-fill fs-1 text-success"></i>
                    
                        <h1 class="text-success"><?= $clients["nb_client"] ?></h1>
                    
                    <p>Nombre total de clients</p>
                </article>
            </div>
            <div class="col-4">
                <article class="card p-3 rounded-4 shadow">
                    <i class="bi bi-journal-check fs-1 text-danger"></i>
                    
                        <h1 class="text-success"><?= $reservations["nb_reserv"] ?></h1>
                    
                    <p>Nombre total de réservations</p>
                </article>
            </div>
        </div>
    </main>
</body>

</html>