<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelBook</title>
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/font/bootstrap-icons.css">
    <!-- <link rel="stylesheet" href="style/index.css"> -->
    <style>
        .color {
            background: linear-gradient(to right, #0d6efd, #5699fe);
        }
    </style>
</head>

<body class="bg-light">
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
    <section class="text-center color text-light p-5">
        <h1>Bienvenue sur TravelBook</h1>
        <p class="m-3 fs-5">Découvrez, réservez et vivez des expériences de voyage inoubliables</p>
        <a href="voyages.php" class="btn btn-outline-light m-3"><b>Voir les voyages</b></a>
    </section>
    <section class="container my-5 text-center">
        <div class="row">
            <div class="col-4">
                <article class="card p-4 rounded-4 shadow">
                    <i class="bi bi-search fs-2 text-primary"></i>
                    <h3>Rechercher des voyages</h3>
                    <p>Trouvez facilement des voyages selon votre budget et destination.</p>
                </article>
            </div>
            <div class="col-4">
                <article class="card p-4 rounded-4 shadow">
                    <i class="bi bi-journal-check fs-2 text-primary"></i>
                    <h3>Réserver en ligne</h3>
                    <p>Effectuez vos réservations en quelques clics simplement.</p>
                </article>
            </div>
            <div class="col-4">
                <article class="card p-4 rounded-4 shadow">
                    <i class="bi bi-person-circle fs-2 text-primary"></i>
                    <h3>Gérer votre profil</h3>
                    <p>Modifiez vos informations et suivez voz réservations.</p>
                </article>
            </div>
        </div>
    </section>
</body>

</html>