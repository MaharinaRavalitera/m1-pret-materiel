<?php
require __DIR__ . '/inc/db.php';

// POST uniquement
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée.');
}

$id = filter_var($_POST['pret_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    http_response_code(400);
    exit('Identifiant invalide.');
}

$pdo = connecter();

// Seul un prêt en cours peut être rendu
$stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
$stmt->execute([$id]);
$equipementId = $stmt->fetchColumn();

if ($equipementId === false) {
    http_response_code(404);
    exit('Aucun prêt en cours avec cet identifiant.');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now', 'localtime')
                           WHERE id = ? AND date_retour_effective IS NULL");
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 1) {
        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'");
        $stmt->execute([$equipementId]);
    }

    $pdo->commit();
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    exit("Le retour n'a pas pu être enregistré.");
}

header('Location: detail.php?id=' . (int) $equipementId);
exit;
