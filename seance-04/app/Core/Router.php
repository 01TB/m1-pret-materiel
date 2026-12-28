<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes) {}

    public function repartir(Request $requete): void
    {
        $methode = $requete->methode();
        $chemin = $requete->chemin();
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, $action]) {
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            [$nomClasse, $nomMethode] = $action;
            $controleur = new $nomClasse($requete);
            $controleur->$nomMethode(...array_map('intval', $trouve));
            return;
        }

        $controleurErreur = new Controller($requete);
        if ($chemin_connu) {
            $controleurErreur->erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }
        $controleurErreur->erreur(404, 'Page introuvable.');
    }
}
