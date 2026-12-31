<h1 class="h3 mb-3">Prêts en retard</h1>

<?php if (!$prets): ?>
  <p>Aucun prêt en retard.</p>
<?php else: ?>
  <ul class="list-group">
    <?php foreach ($prets as $pret): ?>
      <li class="list-group-item">
        <a href="<?= url('equipements/' . (int) $pret['equipement_id']) ?>">
          <?= e($pret['reference'] . ' · ' . $pret['designation']) ?>
        </a>
        : <?= e($pret['emprunteur']) ?> (<?= e($pret['email']) ?>),
        attendu le <?= e(date('d/m/Y', strtotime($pret['date_retour_prevue']))) ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>