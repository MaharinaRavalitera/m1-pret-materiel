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
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
          <button id="theme" type="button" class="btn btn-outline-light btn-sm ms-md-3">Mode sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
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
  </main>

  <footer class="container border-top py-3 mt-5 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
