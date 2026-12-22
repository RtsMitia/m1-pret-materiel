<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Details | Prêt de matériel</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-md">
            <a href="#" class="navbar-brand">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse gap-3" id="navbarNav">
                <a href="index.php" class="nav-link">Accueil</a>
                <a href="liste.php" class="nav-link">Équipements</a>
                <a href="formulaire.php" class="nav-link">Nouveau prêt</a>
            </div>
        </nav>
    </header>

    <main>
        <a href="liste.php">← Retour à la liste</a>
        <section class="border" >
            <div class="row">
                <div class="col-auto">VP-001 ·</div>
                <div class="col-auto">Vidéoprojecteur</div>
                <div class="col-auto"><span class="badge text-bg-success">Disponible</span></div>
            </div>
            <div class="row">
                <div class="col-auto">Salle B12 ·</div>
                <div class="col-auto">acheté en 2023</div>
            </div>
            <a href="formulaire.php" class="btn btn-primary btn-sm my-3">
                Emprunter
            </a>
        </section>
        <section>
            <h5>Historique des prêts</h5>
            <ul>
                <li>Rakoto · 12/11 → 14/11 </li>
                <li>Rakoto · 12/11 → 14/11  </li>
            </ul>
        </section>
    </main>

    <footer class="text-muted text-center mt-4 border-top">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
