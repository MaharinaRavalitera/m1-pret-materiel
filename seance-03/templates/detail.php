<a href="<?= url('equipements') ?>">← Retour à la liste</a>

<div class="card my-3">
  <div class="card-body">
    <h1 class="card-title h4">
      <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
      <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
    </h1>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a class="btn btn-primary" href="<?= url('prets/nouveau') ?>?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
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
        <?= e(date('d/m/Y', strtotime($pret['date_sortie']))) ?> →
        <?= e(date('d/m/Y', strtotime($pret['date_retour_prevue']))) ?> (prévu)
        <?php if ($pret['date_retour_effective']): ?>
          · rendu le <?= e(date('d/m/Y', strtotime($pret['date_retour_effective']))) ?>
        <?php else: ?>
          <form method="post" action="<?= url('prets/' . (int) $pret['id'] . '/retour') ?>" class="d-inline ms-2">
            <button type="submit" class="btn btn-success btn-sm">Enregistrer le retour</button>
          </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
