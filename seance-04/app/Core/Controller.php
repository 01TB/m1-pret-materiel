<?php
namespace App\Core;

use App\Models\Equipement;

class Controller
{
    public function __construct(protected Request $requete) {}

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        extract($donnees);                                   // tableau → variables
        ob_start();                                           // retenir l'affichage
        require __DIR__ . '/../Views/' . $gabarit . '.php';  // quel gabarit ?
        $contenu = ob_get_clean();                            // récupérer l'affichage
        require __DIR__ . '/../Views/layout.php';           // la mise en page
    }

    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
        exit;
    }
}
