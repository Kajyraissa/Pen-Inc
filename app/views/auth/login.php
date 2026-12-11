<?php function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); } ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-header text-center"><h4>Connexion</h4></div>
        <div class="card-body">
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
          <?php endif; ?>

          <form method="post" action="/login" data-form-guard novalidate>
            <?= FormToken::field('login') ?>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input id="email" name="email" type="email" maxlength="254" autocomplete="username" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($email ?? '') ?>" required autofocus>
              <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Mot de passe</label>
              <input id="password" name="password" type="password" autocomplete="current-password" class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>" required>
              <div class="invalid-feedback"><?= e($errors['password'] ?? '') ?></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
          </form>

          <div class="text-center mt-3">
            <a href="/register">Créer un compte</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
<script src="/js/form-guard.js" defer></script>
</body>
</html>
