<?php
require __DIR__ . '/inc/db.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$equipement = false;
$prets = [];

if ($id !== false) {
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement) {
        $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
        $stmt->execute([$id]);
        $prets = $stmt->fetchAll();
    }
}

if (!$equipement) {
    http_response_code(404);
}

function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

$titre = $equipement ? $equipement['reference'] : 'Équipement introuvable';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-dark" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link active" aria-current="true" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
          <button id="theme" type="button" class="btn btn-outline-light btn-sm ms-md-3">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a href="liste.php">← Retour à la liste</a>

    <?php if (!$equipement): ?>
      <div class="alert alert-danger my-3" role="alert">Équipement introuvable.</div>
    <?php else: ?>
      <div class="card my-3">
        <div class="card-body">
          <h1 class="card-title h4">
            <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
            <span class="badge <?= match ($equipement['etat']) {
                'Disponible' => 'text-bg-success',
                'Prêté'      => 'text-bg-warning',
                default      => 'text-bg-danger',
            } ?>"><?= e($equipement['etat']) ?></span>
          </h1>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h2 class="h5">Historique des prêts</h2>
      <?php if (!$prets): ?>
        <p>Aucun prêt enregistré.</p>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach ($prets as $pret): ?>
            <li class="list-group-item">
              <?= e($pret['emprunteur']) ?> ·
              <?= e(dateFr($pret['date_sortie'])) ?> → <?= e(dateFr($pret['date_retour_prevue'])) ?> (prévu)
              <?php if ($pret['date_retour_effective']): ?>
                · rendu le <?= e(dateFr($pret['date_retour_effective'])) ?>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <footer class="container border-top py-3 mt-5 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
