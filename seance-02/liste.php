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
        <h2>Équipements</h2>
        <div class="table-responsive">
             <table class="table table-striped table-hover">
                <thead>
                    <tr>
                    <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge text-bg-success">Disponible</span></td>
                        <td><a href="detail.php" class="btn btn-outline-primary">Voir</a></td>
                    </tr>
                    <tr>
                        <td>VP-002</td><td>Vidéoprojecteur</td><td><span class="badge text-bg-warning">Prêté</span></td>
                        <td><a href="detail.php" class="btn btn-outline-primary">Voir</a></td>
                    </tr>
                    <tr>
                        <td>TV-001</td><td>Télévision</td><td><span class="badge text-bg-danger">En Panne</span></td>
                        <td><a href="detail.php" class="btn btn-outline-primary">Voir</a></td>
                    </tr>
                    <tr>
                        <td>TV-002</td><td>Télévision</td><td><span class="badge text-bg-success">Disponible</span></td>
                        <td><a href="detail.php" class="btn btn-outline-primary">Voir</a></td>
                    </tr>
                </tbody>    
            </table>
        </div>
       
    </main>

    <footer class="text-muted text-center mt-4 border-top">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
