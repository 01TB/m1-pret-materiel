<?php
namespace App\Controllers;

use App\Models\Pret;

use Flight;

class PretController
{
    public function formulaire(): void 
    {
        $this->afficher_formulaire([
            'emprunteur' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'equipement' => (int) (Flight::request()->query['equipement'] ?? 0),   // présélection venant de l'URL
        ]);
    }

    // lire, valider, réafficher ou enregistrer puis rediriger
    public function enregistrer(): void 
    {
        $valeurs = [
            'emprunteur' => trim(Flight::request()->data['emprunteur'] ?? ''),
            'email' => trim(Flight::request()->data['email'] ?? ''),
            'date_sortie' => trim(Flight::request()->data['date_sortie'] ?? ''),
            'date_retour' => trim(Flight::request()->data['date_retour'] ?? ''),
            'remarques' => trim(Flight::request()->data['remarques'] ?? ''),
            'equipement' => (int) (Flight::request()->data['equipement'] ?? 0),
        ];

        $erreurs = Pret::valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficher_formulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        Flight::redirect('/equipements/' . $valeurs['equipement']);
    }
    
    public function retour(string $id): void {
        $id = (int) $id;
        $equipementId = Pret::rendre($id);
        if ($equipementId === false) {
            erreur(404, 'Prêt introuvable.');
        }
        Flight::redirect('/equipements/' . $equipementId);
    }
    
    private function afficher_formulaire(array $valeurs, array $erreurs = []): void
    {
        $equipementsDisponibles = Equipement::disponibles();    

        afficher('formulaire', [
            'equipements' => $equipementsDisponibles,
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retards(): void
    {
        $pretsEnRetard = Pret::enRetard();

        afficher('retards', [
            'prets' => $pretsEnRetard,
            'today' => date('Y-m-d'),
        ], 'Prêts en retard');
    }

}