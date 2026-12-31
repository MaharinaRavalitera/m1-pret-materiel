<?php
namespace App\Models;

use App\Core\Database;
use DateTime;
use Throwable;

class Pret
{
    private const DUREE_MAX_JOURS = 14;
    
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }
        $sortieOk = self::dateValide($valeurs['date_sortie']);
        $retourOk = self::dateValide($valeurs['date_retour_prevue']);
        if (!$sortieOk) {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }
        if (!$retourOk) {
            $erreurs[] = 'La date de retour prévue est obligatoire.';
        }
        if ($sortieOk && $retourOk && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {
            $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
        }

        if ($sortieOk && $retourOk && $valeurs['date_retour_prevue'] >= $valeurs['date_sortie'] && (new DateTime($valeurs['date_sortie']))
        ->diff(new DateTime($valeurs['date_retour_prevue']))->days > self::DUREE_MAX_JOURS) {
        $erreurs[] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX_JOURS . ' jours.';
        }

        if (!Equipement::estDisponible((int) $valeurs['equipement'])) {
            $erreurs[] = 'Choisissez un équipement disponible.';
        }

        return $erreurs;
    }

    // Renvoie false si l'équipement n'est plus disponible
    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $maj->execute([':id' => (int) $valeurs['equipement']]);

            if ($maj->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement, :emprunteur, :email, :sortie, :retour, :remarques)'
            )->execute([
                ':equipement' => (int) $valeurs['equipement'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':sortie' => $valeurs['date_sortie'],
                ':retour' => $valeurs['date_retour_prevue'],
                ':remarques' => $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
            ]);

            $pdo->commit();
            return true;
        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    // Renvoie l'identifiant de l'équipement, ou null si aucun prêt en cours
    public static function rendre(int $id): ?int
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = :id AND date_retour_effective IS NULL');
            $stmt->execute([':id' => $id]);
            $equipementId = $stmt->fetchColumn();

            if ($equipementId === false) {
                $pdo->rollBack();
                return null;
            }

            $pdo->prepare("UPDATE prets SET date_retour_effective = date('now', 'localtime') WHERE id = :id")
                ->execute([':id' => $id]);
            $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id AND etat = 'Prêté'")
                ->execute([':id' => $equipementId]);

            $pdo->commit();
            return (int) $equipementId;
        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    private static function dateValide(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }

    // $aujourdhui permet de tester avec une date fixe
    public static function enRetard(?string $aujourdhui = null): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT p.*, e.reference, e.designation
            FROM prets p
            JOIN equipements e ON e.id = p.equipement_id
            WHERE p.date_retour_effective IS NULL
            AND p.date_retour_prevue < :aujourdhui
            ORDER BY p.date_retour_prevue'
        );
        $stmt->execute([':aujourdhui' => $aujourdhui ?? date('Y-m-d')]);
        return $stmt->fetchAll();
    }
}
