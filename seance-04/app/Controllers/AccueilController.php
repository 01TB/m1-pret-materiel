<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $equipements = Equipement::tous();
        $this->vue('accueil', ['equipements' => $equipements], 'Accueil');
    }
}