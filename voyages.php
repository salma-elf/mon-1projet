<?php
require_once "connexion.php";

try{
$sql = "SELECT destination,description,dateDepart,dateRetour,prix,placesDisponibles FROM voyage WHERE dateDepart>= curdate() and placesDisponibles>0";
// preparation de la requete
$stmt = $pdo->prepare($sql);
// execution
$stmt->execute();
// récupération des données
$voyages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur de récuperation : ".$e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voyages</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
    <style>
       /*  .blue{
            background-color: #0d6efd;
        } */
    </style>
</head>

<body class="bg-light">
    <header class="bg-primary p-4 text-center text-light">
        <h1><i class="bi bi-airplane"></i> Voyages Disponibles</h1>
        <p class="fs-5 mt-3">Découvrez et choisissez votre prochaine destination</p>
    </header>
    <main class="p-5 d-flex justify-content-center">
            <table class="table table-hover table-bordered align-middle fs-5 shadow">
                <thead >
                    <tr>
                        <th class="bg-primary text-white p-4">Destination</th>
                        <th class="bg-primary text-white p-4">Description</th>
                        <th class="bg-primary text-white p-4">Date Départ</th>
                        <th class="bg-primary text-white p-4">Date Retour</th>
                        <th class="bg-primary text-white p-4">Prix</th>
                        <th class="bg-primary text-white p-4">Places Disponibles</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($voyages)) : ?>
                        <?php foreach ($voyages as $voyage): ?>
                            <tr>
                                <td class="p-4"><?= $voyage["destination"] ?></td>
                                <td class="p-4"><?= $voyage["description"] ?></td>
                                <td class="p-4"><?= $voyage["dateDepart"] ?></td>
                                <td class="p-4"><?= $voyage["dateRetour"] ?></td>
                                <td class="p-4"><b><?= $voyage["prix"] ?> DH</b></td>
                                <td class="p-4"><?= $voyage["placesDisponibles"] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Aucun voyage disponible pour le moment !
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
    </main>
</body>

</html>