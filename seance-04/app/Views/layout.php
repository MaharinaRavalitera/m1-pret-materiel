<?php
$chemin = chemin_courant();
$dans_equipements = str_starts_with($chemin, '/equipements');
$dans_prets = $chemin === '/prets/nouveau';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('css/style.css') ?>" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-dark" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand" href="<?= url() ?>"><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link <?= $dans_equipements ? 'active' : '' ?>" href="<?= url('equipements') ?>">Équipements</a></li>
            <li class="nav-item"><a class="nav-link <?= $chemin === '/prets/retards' ? 'active' : '' ?>" href="<?= url('prets/retards') ?>">Retards</a></li>
            <li class="nav-item"><a class="nav-link <?= $dans_prets ? 'active' : '' ?>" href="<?= url('prets/nouveau') ?>">Nouveau prêt</a></li>
          </ul>
          <button id="theme" type="button" class="btn btn-outline-light btn-sm ms-md-3">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <?php if ($message_flash = lire_flash()): ?>
        <div class="alert alert-success" role="status"><?= e($message_flash) ?></div>
    <?php endif; ?>
    <?= $contenu ?>
  </main>

  <footer class="container border-top py-3 mt-5 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= url('js/theme.js') ?>"></script>
</body>
</html>
