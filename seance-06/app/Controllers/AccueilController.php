<?php
namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index(): void
    {
        $equipements = Equipement::tous();
        afficher('accueil', ['equipements' => $equipements], 'Accueil');
    }
}