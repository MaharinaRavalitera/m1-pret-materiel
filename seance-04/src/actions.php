<?php
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';

    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $stmt->execute(['%' . $q . '%']);

    vue('liste', ['equipements' => $stmt->fetchAll(), 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);

    vue('detail', ['equipement' => $equipement, 'prets' => $stmt->fetchAll()], $equipement['reference']);
}

function valeurs_pret(array $source): array
{
    $valeurs = [];
    foreach (['equipement', 'emprunteur', 'email', 'date_sortie', 'date_retour_prevue', 'remarques'] as $cle) {
        $valeurs[$cle] = is_string($source[$cle] ?? null) ? trim($source[$cle]) : '';
    }
    return $valeurs;
}

function afficher_formulaire(array $valeurs, array $erreurs = []): void
{
    $disponibles = connecter()
        ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();

    vue('formulaire', compact('valeurs', 'erreurs', 'disponibles'), 'Nouveau prêt');
}

function action_formulaire(): void
{
    // Seule la présélection vient de l'URL
    afficher_formulaire(valeurs_pret(['equipement' => $_GET['equipement'] ?? '']));
}

function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

function valider_pret(array $v): array
{
    $erreurs = [];

    if ($v['emprunteur'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    $sortieOk = date_valide($v['date_sortie']);
    $retourOk = date_valide($v['date_retour_prevue']);
    if (!$sortieOk) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retourOk) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if ($sortieOk && $retourOk && $v['date_retour_prevue'] < $v['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }

    $stmt = connecter()->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([(int) $v['equipement']]);
    if ((int) $stmt->fetchColumn() === 0) {
        $erreurs[] = 'Choisissez un équipement disponible.';
    }

    return $erreurs;
}

function action_enregistrer(): void
{
    $valeurs = valeurs_pret($_POST);
    $erreurs = valider_pret($valeurs);

    if ($erreurs) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $pdo = connecter();
    $id = (int) $valeurs['equipement'];
    $pdo->beginTransaction();
    try {
        $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
        $maj->execute([$id]);

        if ($maj->rowCount() !== 1) {
            $pdo->rollBack();
            afficher_formulaire($valeurs, ["Cet équipement n'est plus disponible."]);
            return;
        }

        $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([
            $id,
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour_prevue'],
            $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
        ]);
        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        erreur(500, "L'enregistrement a échoué.");
    }

    flash('Prêt enregistré');
    rediriger('equipements/' . $id);
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
    $stmt->execute([$id]);
    $equipementId = $stmt->fetchColumn();

    if ($equipementId === false) {
        erreur(404, 'Aucun prêt en cours avec cet identifiant.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now', 'localtime')
                               WHERE id = ? AND date_retour_effective IS NULL");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 1) {
            $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'")
                ->execute([$equipementId]);
        }
        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        erreur(500, "Le retour n'a pas pu être enregistré.");
    }

    flash('Retour enregistré');
    rediriger('equipements/' . (int) $equipementId);
}
