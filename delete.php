<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "connexion.php";

$message_titre = "";
$message_texte = "";
$is_success = false;

if (isset($_GET['id']) && !empty($_GET['id'])) {

    $idReservation = $_GET['id'];
    $idClient = $_SESSION['user_id'];

    try {
        
        $sql = "DELETE FROM reservation WHERE idReservation = :idRes AND idClient = :idClient";

        // Préparation de la requête
        $stmt = $pdo->prepare($sql);

        // Association des paramètres
        $stmt->bindParam(':idRes', $idReservation);
        $stmt->bindParam(':idClient', $idClient);

        // Exécution de la requête
        if ($stmt->execute()) {

            // Vérification du nombre de lignes supprimées
            if ($stmt->rowCount() > 0) {
                $is_success = true;
                $message_titre = "Réservation supprimée";
                $message_texte = "Votre réservation a été supprimée avec succès.";
            } else {
                $is_success = false;
                $message_titre = "Suppression impossible";
                $message_texte = "Cette réservation n'existe pas ou ne vous appartient pas !";
            }
        } else {
            $is_success = false;
            $message_titre = "Erreur de suppression";
            $message_texte = "Erreur lors de la suppression de la réservation.";
        }
    } catch (PDOException $e) {
        die("Erreur technique : " . $e->getMessage());
    }
} else {
    $message_titre = "Erreur de requête";
    $message_texte = "Aucun identifiant de réservation n'a été fourni.";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppression</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #eef2fa;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center vh-100">

    <main class="bg-white p-5 rounded-4 shadow text-center" style="width: 450px;">

        <?php if ($is_success) : ?>
            <i class="bi bi-trash3 text-danger" style="font-size: 3.5rem;"></i>
            <h3 class="text-danger fw-bold mt-3"><?= $message_titre ?></h3>
        <?php else : ?>
            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3.5rem;"></i>
            <h3 class="text-warning fw-bold mt-3"><?= $message_titre ?></h3>
        <?php endif; ?>

        <p class="text-secondary mt-2 mb-4"><?= $message_texte ?></p>

        <a href="mesReservations.php" class="btn btn-primary px-4 py-2 rounded-3 fw-medium w-100">
            <i class="bi bi-arrow-left me-1"></i> Retour à mes réservations
        </a>

    </main>

</body>

</html>