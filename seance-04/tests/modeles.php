<?php
// Base temporaire, définie AVANT la configuration
define('DB_FILE', tempnam(sys_get_temp_dir(), 'pret_test_'));

require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    echo ($condition ? 'OK    ' : 'ÉCHEC ') . $message . "\n";
    if (!$condition) {
        $echecs++;
    }
}

try {
    Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

    verifier(count(Equipement::tous()) === 4, 'tous() renvoie 4 équipements');

    $resultat = Equipement::tous('Cam');
    verifier(count($resultat) === 1 && $resultat[0]['reference'] === 'CA-007', 'tous("Cam") trouve la caméra');

    $equipement = Equipement::trouver(1);
    verifier($equipement !== false && $equipement['reference'] === 'VP-001', 'trouver(1) renvoie VP-001');
    verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');

    $valide = [
        'equipement' => '1',
        'emprunteur' => 'Test',
        'email' => 'test@example.com',
        'date_sortie' => '2026-12-10',
        'date_retour_prevue' => '2026-12-15',
        'remarques' => '',
    ];
    // Avec +, les valeurs de gauche remplacent celles de $valide
    verifier(Pret::valider($valide) === [], 'valider() accepte un cas valide');
    verifier(count(Pret::valider(['email' => 'abc'] + $valide)) === 1, 'valider() refuse un e-mail invalide');
    verifier(count(Pret::valider(['equipement' => '2'] + $valide)) === 1, 'valider() refuse un équipement déjà prêté');

    verifier(Pret::enregistrer($valide) === true, 'enregistrer() réussit');
    verifier(Equipement::trouver(1)['etat'] === 'Prêté', "l'équipement passe à Prêté");

    $prets = Pret::deEquipement(1);
    verifier(($prets[0]['emprunteur'] ?? '') === 'Test', "le prêt est dans l'historique");
    verifier(Pret::rendre((int) ($prets[0]['id'] ?? 0)) === 1, "rendre() renvoie l'équipement 1");
    verifier(count(Pret::enRetard('2026-12-20')) === 0, "pas de retard le jour prévu");
    verifier(count(Pret::enRetard('2026-12-21')) === 1, "retard dès le lendemain");
    verifier(Equipement::trouver(1)['etat'] === 'Disponible', "l'équipement revient à Disponible");
    verifier(Pret::enRetard('2026-12-16') === [], "enRetard() ne renvoie aucun prêt en retard");
    verifier(Pret::valider(['date_retour_prevue' => '2026-12-24'] + $valide) === [],'valider() accepte un prêt de 14 jours');
    verifier(count(Pret::valider(['date_retour_prevue' => '2026-12-25'] + $valide)) === 1,'valider() refuse un prêt de 15 jours');
} catch (Throwable $ex) {
    verifier(false, 'Exception : ' . $ex->getMessage());
} finally {
    // Fermer la connexion (nécessaire sous Windows), puis supprimer
    (new ReflectionProperty(Database::class, 'pdo'))->setValue(null, null);
    unlink(DB_FILE);
}

echo $echecs === 0 ? "Tous les tests passent.\n" : "$echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);