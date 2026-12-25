<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];

// Valeurs par défaut (GET), dont la présélection (exigence 3)
$valeurs = [
    'equipement' => $_GET['equipement'] ?? '',
    'emprunteur' => '',
    'email' => '',
    'date_sortie' => '',
    'date_retour_prevue' => '',
    'remarques' => '',
];

function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs as $cle => $v) {
        $saisie = $_POST[$cle] ?? '';
        $valeurs[$cle] = is_string($saisie) ? trim($saisie) : '';
    }

    // Validation (exigence 4)
    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    $sortieOk = dateValide($valeurs['date_sortie']);
    $retourOk = dateValide($valeurs['date_retour_prevue']);
    if (!$sortieOk) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retourOk) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if ($sortieOk && $retourOk && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([(int) $valeurs['equipement']]);
    if ((int) $stmt->fetchColumn() === 0) {
        $erreurs[] = "Choisissez un équipement disponible.";
    }

    // Enregistrement en une transaction (exigences 6 et 7)
    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $maj->execute([(int) $valeurs['equipement']]);

            if ($maj->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = "Cet équipement n'est plus disponible.";
            } else {
                $ajout = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $ajout->execute([
                    (int) $valeurs['equipement'],
                    $valeurs['emprunteur'],
                    $valeurs['email'],
                    $valeurs['date_sortie'],
                    $valeurs['date_retour_prevue'],
                    $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
                ]);
                $pdo->commit();
                header('Location: detail.php?id=' . (int) $valeurs['equipement']);
                exit;
            }
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "L'enregistrement a échoué.";
        }
    }
}

$disponibles = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
?>

<?php
$titre = 'Nouveau prêt';
$page = 'formulaire';
require __DIR__ . '/inc/header.php';
?>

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

    <form method="post" action="formulaire.php" novalidate>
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
      <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom</label>
        <input class="form-control" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($valeurs['email']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="date_sortie">Date de sortie</label>
        <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="date_retour_prevue">Retour prévu</label>
        <input type="date" class="form-control" id="date_retour_prevue" name="date_retour_prevue" value="<?= e($valeurs['date_retour_prevue']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques"><?= e($valeurs['remarques']) ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
    
  <?php require __DIR__ . '/inc/footer.php'; ?>
