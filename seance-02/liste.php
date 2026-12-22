<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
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
                <?php if(!empty($equipements)): ?>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <?php if($eq['etat'] == "Disponible"): ?>
                            <td><span class="badge text-bg-success"><?= e($eq['etat']) ?></span></td>
                        <?php elseif($eq['etat'] == "Prêté"): ?>
                            <td><span class="badge text-bg-warning"><?= e($eq['etat']) ?></span></td>
                        <?php elseif($eq['etat'] == "En panne"): ?>
                            <td><span class="badge text-bg-danger"><?= e($eq['etat']) ?></span></td>
                        <?php endif ?>
                        <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Aucun équipement</p>
                <?php endif ?>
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
