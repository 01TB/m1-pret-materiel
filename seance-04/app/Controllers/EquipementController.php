<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->requete->get('q');
        $this->vue('liste', ['equipements' => Equipement::tous($q), 'q' => $q], 'Liste des équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $emprunts = Pret::deEquipement($id);
        $this->vue('detail', ['equipement' => $equipement, 'emprunts' => $emprunts], "Détails de l'équipement {$equipement['designation']}");
    }
}