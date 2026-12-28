<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$q = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();

// couleur pour chaque etat
$couleurs = [
    'Disponible' => 'success',
    'Prêté'      => 'warning',
    'En panne'   => 'danger',
];

?>

<?php
$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>

    <h1 class="h3 mb-3">Équipements</h1>

    <form method="get" action="liste.php" class="d-flex gap-2 mb-3">
      <input class="form-control" type="search" name="q" value="<?= e($q) ?>" 
             placeholder="Désignation" aria-label="Rechercher par désignation">
      <button class="btn btn-primary" type="submit">Rechercher</button>
    </form>

    <?php if (empty($equipements)): ?>
      <div class="alert alert-info">Aucun équipement</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead>
            <tr>
              <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($equipements as $eq): ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td>
                  <span class="badge text-bg-<?= $couleurs[$eq['etat']] ?? 'secondary' ?>">
                    <?= e($eq['etat']) ?>
                  </span>
                </td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  <?php require __DIR__ . '/inc/footer.php'; ?>
