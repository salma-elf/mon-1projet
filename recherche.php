<?php
require_once "connexion.php";

$errors = [];
$destination = "";
$prix = "";
$performed_search = false;
$stmt = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["destination"]) && isset($_POST["prix"])) {

        $destination = htmlspecialchars(trim($_POST["destination"]));
        $prix = htmlspecialchars(trim($_POST["prix"]));

        // validation
        if (empty($destination) && empty($prix)) {
            $errors[] = "Vous devez remplir un champ de recherche !";
        }
        // result: afficher a partir de la table sql
        if (empty($errors)) {
            $performed_search = true;
            try {
                if (!empty($destination) && !empty($prix)) {
                    $sql = "SELECT destination, dateDepart, dateRetour, prix, placesDisponibles from voyage WHERE destination LIKE :destination and prix <= :prix ";
                    $stmt = $pdo->prepare($sql);

                    $like_parameter = "%$destination%";
                    $stmt->bindParam(":destination", $like_parameter);
                    $stmt->bindParam(":prix", $prix);
                } elseif (!empty($destination) && empty($prix)) {
                    $sql = "SELECT destination, dateDepart, dateRetour, prix, placesDisponibles from voyage WHERE destination LIKE :destination";
                    $stmt = $pdo->prepare($sql);

                    $like_parameter = "%$destination%";
                    $stmt->bindParam(":destination", $like_parameter);
                } elseif (empty($destination) && !empty($prix)) {
                    $sql = "SELECT destination, dateDepart, dateRetour, prix, placesDisponibles from voyage WHERE prix <= :prix";
                    $stmt = $pdo->prepare($sql);

                    $like_parameter = "%$destination%";

                    $stmt->bindParam(":prix", $prix);
                }


                $stmt->execute();

                $voyages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {

                die("Erreur de récuperation" . $e->getMessage());
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
</head>

<body>
    <header class="bg-primary text-light p-3 text-center">
        <h1><i class="bi bi-search"></i> Recherche des voyages</h1>
        <p>Recherchez un voyage selon la destination et le prix</p>
    </header>
    <main class="container">
        <?php if (!empty($errors)) : ?>
            <div class="alert alert-danger mt-3">
                <?php foreach ($errors as $error) : ?>
                    <?= $error ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <section class="container p-3 my-3 border border-2 shadow rounded-4">
            <h2>Crières de recherche</h2>
            <form action="" method="post">
                <div class="row py-3">
                    <div class="col-6">
                        <label for="destination" class="form-label">Destination</label>
                        <input type="text" id="destination" class="form-control" name="destination" placeholder="Ex: Paris, istanbul..." value="<?= $destination ?>">
                    </div>
                    <div class="col-6">
                        <label for="prix" class="form-label">Prix maximum (DH)</label>
                        <input type="text" id="prix" class="form-control" name="prix" placeholder="Ex: 10000" value="<?= $prix ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary p-2 form-control"><i class="bi bi-search"></i> Rechercher</button>
            </form>
        </section>
        <section class="container p-3 my-3 border border-2 shadow rounded-4">
            <h2>Résultats de recherche</h2>
            <?php if (!empty($voyages)) : ?>
                <table class="table table-bordered align-middle table-hover table-responsive mt-3">
                    <thead>
                        <tr>
                            <th>Destination</th>
                            <th>Date Départ</th>
                            <th>Date Retour</th>
                            <th>Prix</th>
                            <th>Places Disponibles</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($voyages as $v) : ?>
                            <tr>
                                <td><?= $v["destination"] ?></td>
                                <td><?= $v["dateDepart"] ?></td>
                                <td><?= $v["dateRetour"] ?></td>
                                <td><?= $v["prix"] ?></td>
                                <td><?= $v["placesDisponibles"] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($performed_search) : ?>
                <div class="alert alert-warning">
                    Aucun voyage correspondant !
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>