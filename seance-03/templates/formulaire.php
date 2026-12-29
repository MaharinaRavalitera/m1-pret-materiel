<h1 class="h3 mb-3">Nouveau prêt</h1>

<?php if ($erreurs): ?>
  <div class="alert alert-danger" role="alert">
    <ul class="mb-0">
      <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="<?= url('prets/nouveau') ?>" novalidate>
  <div class="mb-3">
    <label class="form-label" for="equipement">Équipement</label>
    <select class="form-select" id="equipement" name="equipement">
      <option value="">-- Choisir --</option>
      <?php foreach ($disponibles as $eq): ?>
        <option value="<?= (int) $eq['id'] ?>" <?= (string) $eq['id'] === $valeurs['equipement'] ? 'selected' : '' ?>>
          <?= e($eq['reference'] . ' - ' . $eq['designation']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <?php foreach ([
      'emprunteur' => ['Nom', 'text'],
      'email' => ['E-mail', 'email'],
      'date_sortie' => ['Date de sortie', 'date'],
      'date_retour_prevue' => ['Retour prévu', 'date'],
  ] as $nom => [$libelle, $type]): ?>
    <div class="mb-3">
      <label class="form-label" for="<?= $nom ?>"><?= $libelle ?></label>
      <input class="form-control" type="<?= $type ?>" id="<?= $nom ?>" name="<?= $nom ?>" value="<?= e($valeurs[$nom]) ?>">
    </div>
  <?php endforeach; ?>
  <div class="mb-3">
    <label class="form-label" for="remarques">Remarques</label>
    <textarea class="form-control" id="remarques" name="remarques"><?= e($valeurs['remarques']) ?></textarea>
  </div>
  <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
