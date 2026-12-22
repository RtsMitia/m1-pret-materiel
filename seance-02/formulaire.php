<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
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

    <main class="container my-3">
        <h2>Nouveau prêt</h2>
        <form action="#" method="post">

            <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
            <input class="form-control" type="text" id="emprunteur" name="emprunteur" required>

            <label class="form-label" for="email">E-mail</label>
            <input  class="form-control" type="email" id="email" name="email" required>

            <label class="form-label" for="equipement">Équipement</label>
            <select class="form-select"  id="equipement" name="equipement">
                <option value="VP-001">Vidéoprojecteur</option>
                <option value="VP-002">Vidéoprojecteur</option>
                <option value="TV-001">Télévision</option>
                <option value="TV-002">Télévision</option>
            </select>

            <div class="row">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="date_sortie">Date de sortie</label>
                    <input class="form-control " type="date" id="date_sortie" name="date_sortie" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="date_retour">Retour prévu</label>
                    <input class="form-control" type="date" id="date_retour" name="date_retour" required>
                </div>
            </div>
           

            <label class="form-label" for="remarques">Remarques</label>
            <textarea  class="form-control" id="remarques" name="remarques" rows="3"></textarea>

            <button type="submit" class="btn btn-primary mt-3">Enregistrer le prêt</button>
        </form>

    </main>

    <footer class="text-muted text-center mt-4 border-top">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
