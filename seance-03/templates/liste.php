<h1 class="h3 mb-3">Équipements</h1>
<form method="get" action="<?= url('equipements') ?>" class="d-flex gap-2 mb-3">
  <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Désignation" aria-label="Rechercher par désignation">
  <button class="btn btn-primary" type="submit">Rechercher</button>
</form>
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle">
    <thead>
      <tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php foreach ($equipements as $eq): ?>
        <tr>
          <td><?= e($eq['reference']) ?></td>
          <td><?= e($eq['designation']) ?></td>
          <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="<?= url('equipements/' . (int) $eq['id']) ?>">Voir</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
