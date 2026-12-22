<?php
session_start();

// Protection
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "connexion.php";

$errors = [];
$success_msg = "";

// find user data from DB using ID saved in session
try {
    $sql = "SELECT * FROM client WHERE idClient = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur technique : " . $e->getMessage());
}

// pour update
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["email"]) && isset($_POST["tel"]) && isset($_POST["login"])) {
        $email = htmlspecialchars(trim($_POST["email"]));
        $tel = htmlspecialchars(trim($_POST["tel"]));
        $login = htmlspecialchars(trim($_POST["login"]));
        $new_password = trim($_POST["new_pswd"]);

        // Validations
        if (empty($email)) {
            $errors[] = "Email obligatoire !";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email invalide !";
        }
        if (empty($login)) {
            $errors[] = "Login obligatoire !";
        }
        $telregex = "/^(?:\+212|0)([5-7])[0-9]{8}$/";
        if (empty($tel)) {
            $errors[] = "Téléphone obligatoire !";
        } elseif (!preg_match($telregex, $tel)) {
            $errors[] = "Format de téléphone invalide !";
        }
        if (!empty($new_password) && strlen($new_password) < 8) {
            $errors[] = "Le nouveau mot de passe doit contenir au moins 8 caractères !";
        }

        // Save data if no errors found
        if (empty($errors)) {
            try {
                // update new pswrd
                if (!empty($new_password)) {
                    $sql = "UPDATE client SET email = :email, telephone = :tel, login = :login, password = :password WHERE idClient = :id";
                    $stmt = $pdo->prepare($sql);
                    $hashed_p = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt->bindParam(':password', $hashed_p);
                } else {
                    $sql = "UPDATE client SET email = :email, telephone = :tel, login = :login WHERE idClient = :id";
                    $stmt = $pdo->prepare($sql);
                }

                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':tel', $tel);
                $stmt->bindParam(':login', $login);
                $stmt->bindParam(':id', $_SESSION['user_id']);

                if ($stmt->execute()) {
                    $success_msg = "Profil mis à jour avec succès !";
                    
                    // Refresh variables
                    $user['email'] = $email;
                    $user['telephone'] = $tel;
                    $user['login'] = $login;
                    $_SESSION['user_login'] = $login; 
                } else {
                    $errors[] = "Erreur lors de la mise à jour.";
                }

            } catch (PDOException $e) {
                $errors[] = "Erreur : " . $e->getMessage();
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
    <title>Mon Profil</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
    <style>
        .color { background: linear-gradient(to right, #0d6efd, #5699fe); min-height: 100vh; }
    </style>
</head>
<body class="color">
    <main class="container border border-2 shadow rounded-4 w-50 mt-4 p-4 bg-white">
        <div class="bg-primary rounded-circle text-center p-2 m-auto" style="width: 80px ; height: 80px;">
            <i class="bi bi-person text-white fs-1"></i>
        </div>
        <h2 class="text-primary fw-medium text-center mt-2">Mon Profil</h2>
        <p class="text-secondary text-center small">Modifier vos informations personnelles</p>

        <div class="alert alert-light border text-center text-secondary small py-2 my-3">
            CIN : <?= $user['cin'] ?> | Nom : <?= $user['nom'] ?> | Prénom : <?= $user['prenom'] ?>
        </div>

        <?php if (!empty($success_msg)) : ?>
            <div class="text-success text-center my-2 small fw-medium">
                <i class="bi bi-check-circle-fill"></i> <?= $success_msg ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)) : ?>
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0">
                    <?php foreach ($errors as $error) : ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="container mt-2">
            <div class="row">
                <div class="col-6 mb-3">
                    <label for="email" class="form-label small fw-bold mb-1">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?= $user['email'] ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="tel" class="form-label small fw-bold mb-1">Téléphone</label>
                    <input type="text" name="tel" id="tel" class="form-control" value="<?= $user['telephone'] ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="login" class="form-label small fw-bold mb-1">Login</label>
                    <input type="text" name="login" id="login" class="form-control" value="<?= $user['login'] ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="new_pswd" class="form-label small fw-bold mb-1">Nouveau mot de passe</label>
                    <input type="password" name="new_pswd" id="new_pswd" class="form-control" >
                </div>
                
                <div class="mt-2">
                    <button type="submit" class="btn btn-primary form-control p-2">
                        <i class="bi bi-download"></i> Enregistrer les modifications
                    </button>
                </div>
                
                <div class="text-center mt-3">
                    <a href="logout.php" class="text-danger small text-decoration-none">Se déconnecter</a>
                </div>
            </div>
        </form>
    </main>
</body>
</html>