<?php
session_start();

// diriger vers profil if logged in
if (isset($_SESSION['user_id'])) {
    header("Location: profil.php");
    exit();
}

require_once "connexion.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["login"]) && isset($_POST["pswd"])) {
        $login = htmlspecialchars(trim($_POST["login"]));
        $mot_de_passe = htmlspecialchars(trim($_POST["pswd"]));

        if (empty($login)) {
            $errors[] = "Login obligatoire !";
        }
        if (empty($mot_de_passe)) {
            $errors[] = "Mot de passe obligatoire !";
        }

        if (empty($errors)) {
            try {
                // Find the user matching this login
                $sql = "SELECT * FROM client WHERE login = :login";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':login', $login);
                $stmt->execute();
                
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                // Verify password frm db
                if ($user && password_verify($mot_de_passe, $user['password'])) {
                    
                    $_SESSION['user_id'] = $user['idClient'];
                    /* $_SESSION['user_cin'] = $user['cin'];
                    $_SESSION['user_nom'] = $user['nom'];
                    $_SESSION['user_prenom'] = $user['prenom']; */

                    header("Location: profil.php");
                    exit();
                } else {c:\Users\PCGOLD~1\AppData\Local\Temp\Rar$DRa9008.48122\Cours13DémonstrtionDOM
                    $errors[] = "Login ou mot de passe incorrect !";
                }

            } catch (PDOException $e) {
                die("Erreur technique : " . $e->getMessage());
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelBook - Connexion</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
    <style>
        .color { background: linear-gradient(to right, #0d6efd, #5699fe); }
    </style>
</head>
<body class="color">
    <main class="container border border-2 shadow rounded-4 w-50 mt-5 p-4 bg-white">
        <div class="bg-primary rounded-circle text-center p-2 m-auto" style="width: 80px ; height: 80px;">
            <i class="bi bi-airplane text-white fs-1"></i>
        </div>
        <h2 class="text-primary fw-medium text-center mt-2">TravelBook</h2>
        <p class="text-secondary text-center ">Connexion à votre espace client</p>
        
        <?php if (!empty($errors)) : ?>
            <div class="alert alert-danger my-3">
                <ul>
                    <?php foreach ($errors as $error) : ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="container mt-3">
            <div class="row">
                <div class="mt-3">
                    <label tribes="login" class="form-label">Login</label>
                    <input type="text" name="login" id="login" class="form-control border border-black" placeholder="Votre login" value="<?= isset($login) ? $login : '' ?>">
                </div>
                <div class="mt-3">
                    <label for="pswd" class="form-label">Mot de passe</label>
                    <input type="password" id="pswd" name="pswd" class="form-control border border-black" placeholder="Votre mot de passe">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary form-control mt-4 p-2">Se connecter</button>
                    <a href="inscription.php" class="btn btn-outline-primary form-control mt-2 p-2">S'inscrire</a>
                </div>
            </div>
        </form>
    </main>
</body>
</html>