<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void 
    {
        $this->afficher_formulaire([
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'equipement' => (int) ($this->requete->get('equipement') ?? 0),   // présélection venant de l'URL
        ]);
    }

    // lire, valider, réafficher ou enregistrer puis rediriger
    public function enregistrer(): void 
    {
        $valeurs = [
            'emprunteur' => trim($this->requete->post('emprunteur') ?? ''),
            'email' => trim($this->requete->post('email') ?? ''),
            'date_sortie' => trim($this->requete->post('date_sortie') ?? ''),
            'date_retour' => trim($this->requete->post('date_retour') ?? ''),
            'remarques' => trim($this->requete->post('remarques') ?? ''),
            'equipement' => (int) ($this->requete->post('equipement') ?? 0),
        ];

        $erreurs = Pret::valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficher_formulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        $this->rediriger('equipements/' . $valeurs['equipement']);
    }
    
    public function retour(int $id): void {
        $equipementId = Pret::rendre($id);
        if ($equipementId === false) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        $this->rediriger('equipements/' . $equipementId);
    }
    
    private function afficher_formulaire(array $valeurs, array $erreurs = []): void
    {
        $equipementsDisponibles = Equipement::disponibles();    

        $this->vue('formulaire', [
            'equipements' => $equipementsDisponibles,
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retards(): void
    {
        $pretsEnRetard = Pret::enRetard();

        $this->vue('retards', [
            'prets' => $pretsEnRetard,
            'today' => date('Y-m-d'),
        ], 'Prêts en retard');
    }

}