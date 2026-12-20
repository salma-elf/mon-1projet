<?php
session_start();

// page protégée
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once "connexion.php";

try {
    $sql = "SELECT * FROM voyage WHERE dateDepart>= curdate() and placesDisponibles>0";
    // preparation de la requete
    $stmt = $pdo->prepare($sql);
    // execution
    $stmt->execute();
    // récupération des données
    $voyages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de récuperation : " . $e->getMessage());
}

$errors = [];
$success_msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // recuperation et validation des données :

    if (isset($_POST["idVoyage"]) && isset($_POST["nbPersonnes"])) {
        $idv = htmlspecialchars(trim($_POST["idVoyage"]));
        $nbp = htmlspecialchars(trim($_POST["nbPersonnes"]));

        if (empty($idv)) {
            $errors[] = "voyage obligatoire !";
        }
        if (empty($nbp)) {
            $errors[] = "Nombre de personnes obligatoire !";
        }
        try {
            $sql = "SELECT placesDisponibles FROM voyage WHERE idVoyage = :idVoyage";
            // preparation de la requete
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam('idVoyage', $idv);
            // execution
            $stmt->execute();
            // récupération des données
            $vo = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erreur de récuperation : " . $e->getMessage());
        }

        // insertion dans la bd :
        if (empty($errors) && $nbp < $vo["placesDisponibles"]) {
            try {
                $sql = "INSERT INTO reservation (idClient, idVoyage, nbPersonnes) VALUES (:idClient, :idVoyage, :nbPersonnes)";

                $stmt = $pdo->prepare($sql);

                $stmt->bindParam(':idClient', $_SESSION["user_id"]);
                $stmt->bindParam(':idVoyage', $idv);
                $stmt->bindParam(':nbPersonnes', $nbp);


                if ($stmt->execute()) {
                    $success_msg = "Reservation réussie !";

                    $sql = "UPDATE voyage SET placesDisponibles = placesDisponibles-:nbPersonnes  WHERE idVoyage =:idVoyage";
                    $stmt = $pdo->prepare($sql);
                    $stmt->bindParam(':idVoyage', $idv);
                    $stmt->bindParam(':nbPersonnes', $nbp);
                    $stmt->execute();
                } else {
                    $errors[] = "Erreur lors de la reservation !";
                }
            } catch (PDOException $e) {
                die("Erreur technique " . $e->getMessage());
            }
        } else {
            $errors[] = "Places indisponibles !";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Réservation</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <header class="bg-primary p-4 text-center text-light">
        <h1><i class="bi bi-plus-circle"></i> Nouvelle Réservation</h1>
        <p class="fs-5 mt-3">Remplissez le formulaire pour réserver votre voyage</p>
    </header>

    <main class="p-5 d-flex justify-content-center">
        <div class="card shadow border-0 p-4" style="width: 100%; max-width: 900px; border-radius: 15px;">

            <div class="alert alert-light text-muted mb-4 border-0 bg-light p-3" role="alert" style="font-size: 0.95rem;">
                Choisissez un voyage disponible et indiquez le nombre de personnes.
            </div>

            <form action="ajouterReservation.php" method="POST">

                <div class="mb-4">
                    <label for="idVoyage" class="form-label text-secondary fs-6">Voyage</label>
                    <select name="idVoyage" id="idVoyage" class="form-select form-select-lg fs-6 text-muted">

                        <option value="">choisir un voyage</option>
                        <?php foreach ($voyages as $v) : ?>
                            <option value="<?= $v["idVoyage"] ?>"><?= $v["destination"] ?> - <?= $v["dateDepart"] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="nbPersonnes" class="form-label text-secondary fs-6">Nombre de personnes</label>
                    <input type="number" name="nbPersonnes" id="nbPersonnes" class="form-control form-select-lg fs-6" value="2" min="1" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-normal py-2 fs-6">
                    <i class="bi bi-check-circle"></i> Ajouter la réservation
                </button>

            </form>

            <div class="text-center mt-4">
                <p class="text-success mb-3" style="font-size: 0.95rem;">Réservation enregistrée avec succès</p>
                <a href="mesReservations.php" class="text-decoration-none text-primary" style="font-size: 0.95rem;">
                    &larr; Retour à mes réservations
                </a>
            </div>

        </div>

    </main>
    <?php if (!empty($success_msg)) : ?>
        <div class="alert alert-success my-3">
            <?= $success_msg ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($errors)) : ?>
        <div class="alert alert-danger my-3">
            <ul>
                <?php foreach ($errors as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</body>

</html>