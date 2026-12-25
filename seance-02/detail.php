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

<?php
$page = 'detail';
require __DIR__ . '/inc/header.php';
?>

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
              <?php if ($pret['date_retour_effective'] === null): ?>
                <form method="post" action="retour.php" class="d-inline ms-2">
                  <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                  <button type="submit" class="btn btn-success btn-sm">Enregistrer le retour</button>
                </form>
              <?php endif; ?>
            </li>    
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
    
  <?php require __DIR__ . '/inc/footer.php'; ?>
