<?php
namespace App\Controllers;

use Flight;

use App\Models\Equipement;
use App\Models\Pret;

class EquipementController
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        afficher('liste', ['equipements' => Equipement::tous($q), 'q' => $q], 'Liste des équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            erreur(404, 'Équipement introuvable.');
        }

        $emprunts = Pret::deEquipement($id);
        afficher('detail', ['equipement' => $equipement, 'emprunts' => $emprunts], "Détails de l'équipement {$equipement['designation']}");
    }
}