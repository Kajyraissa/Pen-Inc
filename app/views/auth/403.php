<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accès refusé</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<main class="container app-main app-error mt-5 text-center">
  <h1 class="display-4">403</h1>
  <p class="lead">Accès refusé : vous n'avez pas les droits nécessaires pour cette page.</p>
  <a class="btn btn-primary" href="/index">Retour</a>
  <a class="btn btn-outline-secondary" href="/logout">Déconnexion</a>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
