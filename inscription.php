<?php
require_once "connexion.php";

$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // recuperation et validation des données :

    if (isset($_POST["cin"]) && isset($_POST["nom"]) && isset($_POST["prenom"]) && isset($_POST["email"]) && isset($_POST["pswd"]) && isset($_POST["confirmation"]) && isset($_POST["login"]) && isset($_POST["tel"])) {
        $cin = htmlspecialchars(trim($_POST["cin"]));
        $nom = htmlspecialchars(trim($_POST["nom"]));
        $prenom = htmlspecialchars(trim($_POST["prenom"]));
        $email = htmlspecialchars(trim($_POST["email"]));
        $mot_de_passe = htmlspecialchars(trim($_POST["pswd"]));
        $confirmation = htmlspecialchars(trim($_POST["confirmation"]));
        $login = htmlspecialchars(trim($_POST["login"]));
        $tel = htmlspecialchars(trim($_POST["tel"]));

        if (empty($cin)) {
            $errors[] = "CIN obligatoire !";
        }
        if (empty($nom)) {
            $errors[] = "Nom obligatoire !";
        }
        if (empty($prenom)) {
            $errors[] = "Prenom obligatoire !";
        }
        if (empty($email)) {
            $errors[] = "Email obligatoire !";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email invalide !";
        }
        if (empty($mot_de_passe)) {
            $errors[] = "Mot de passe obligatoire !";
        } elseif (strlen($mot_de_passe) < 8) {
            $errors[] = "Le mot de passe doit contenir au minimum 8 caractères !";
        }
        if (empty($confirmation)) {
            $errors[] = "Confirmation de mot de passe oligatoire.";
        } elseif ($confirmation !== $mot_de_passe) {
            $errors[] = "Les deux mots de passe ne correspondent pas.";
        }
        if (empty($login)) {
            $errors[] = "Login obligatoire !";
        }
        $telregex = "/^(?:\+212|0)([5-7])[0-9]{8}$/";
        if (empty($tel)) {
            $errors[] = "Téléphone obligatoire !";
        } elseif (!preg_match($telregex, $tel)) {
            $errors[] = "Format de telephone invalide !";
        }

        // insertion dans la bd :
        if (empty($errors)) {
            try {
                $sql = "INSERT INTO client (cin, nom, prenom, email, telephone, login, password) VALUES (:cin, :nom, :prenom, :email, :tel, :login, :mot_de_passe)";

                $stmt = $pdo->prepare($sql);

                $stmt->bindParam(':cin', $cin);
                $stmt->bindParam(':nom', $nom);
                $stmt->bindParam(':prenom', $prenom);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':tel', $tel);
                $stmt->bindParam(':login', $login);

                $mdp = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                $stmt->bindParam(':mot_de_passe', $mdp);

                if ($stmt->execute()) {
                    $success_msg = "Inscription réussie !";
                } else {
                    $errors[] = "Erreur lors de l'insertion !";
                }
            } catch (PDOException $e) {
                die("Erreur technique " . $e->getMessage());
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
    <title>Inscription</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
    <style>
        .color {
            background: linear-gradient(to right, #0d6efd, #5699fe);
        }
    </style>
</head>

<body class="color">
    <main class="container border border-2 shadow rounded-4 w-50 mt-3 p-4 bg-white">
        <div class="bg-primary rounded-circle text-center p-2 m-auto" style="width: 80px ; height: 80px;">
            <i class="bi bi-person-circle text-white fs-1"></i>
        </div>
        <h2 class="text-primary fw-medium text-center">Inscription Client</h2>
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
        <form action="" method="POST" class="container mt-3">
            <div class="row">
                <div>
                    <label for="cin" class="form-label">CIN</label>
                    <input type="text" name="cin" id="cin" class="form-control border border-black">
                </div>
                <div class="col-6 mt-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="nom" class="form-control border border-black">
                </div>
                <div class="col-6 mt-3">
                    <label for="prenom" class="form-label">Prenom</label>
                    <input type="text" name="prenom" id="prenom" class="form-control border border-black">
                </div>
                <div class="mt-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control border border-black">
                </div>
                <div class="col-6 mt-3">
                    <label for="pswd" class="formal-label">Mot de passe</label>
                    <input type="password" id="pswd" name="pswd" class="form-control border border-black">
                </div>
                <div class="col-6 mt-3">
                    <label for="confirmation" class="formal-label">Confirmation</label>
                    <input type="password" id="confirmation" name="confirmation" class="form-control border border-black">
                </div>
                <div class="mt-3">
                    <label for="login" class="form-label">Login</label>
                    <input type="text" name="login" id="login" class="form-control border border-black">
                </div>
                <div class="mt-3">
                    <label for="tel" class="form-label">Téléphone</label>
                    <input type="text" name="tel" id="tel" class="form-control border border-black">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary form-control mt-4 p-2">S'inscrire</button>
                </div>
            </div>

        </form>
    </main>
</body>

</html>