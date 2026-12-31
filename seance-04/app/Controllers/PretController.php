<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    private const CHAMPS = ['equipement', 'emprunteur', 'email', 'date_sortie', 'date_retour_prevue', 'remarques'];

    public function formulaire(): void
    {
        $valeurs = array_fill_keys(self::CHAMPS, '');
        $valeurs['equipement'] = $this->requete->get('equipement');
        $this->afficher($valeurs);
    }

    public function enregistrer(): void
    {
        $valeurs = [];
        foreach (self::CHAMPS as $champ) {
            $valeurs[$champ] = $this->requete->post($champ);
        }

        $erreurs = Pret::valider($valeurs);
        if (!$erreurs && !Pret::enregistrer($valeurs)) {
            $erreurs[] = "Cet équipement n'est plus disponible.";
        }
        if ($erreurs) {
            $this->afficher($valeurs, $erreurs);
            return;
        }

        flash('Prêt enregistré');
        $this->rediriger('equipements/' . (int) $valeurs['equipement']);
    }

    public function retour(int $id): void
    {
        $equipementId = Pret::rendre($id);
        if ($equipementId === null) {
            $this->erreur(404, 'Aucun prêt en cours avec cet identifiant.');
        }

        flash('Retour enregistré');
        $this->rediriger('equipements/' . $equipementId);
    }

    private function afficher(array $valeurs, array $erreurs = []): void
    {
        $this->vue('formulaire', [
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'disponibles' => Equipement::disponibles(),
        ], 'Nouveau prêt');
    }

    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }
}
