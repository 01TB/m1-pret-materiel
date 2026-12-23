<?php

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'bg-success',
        'Prêté'      => 'bg-warning',
        'En panne'   => 'bg-danger',
        default      => 'bg-light text-dark',
    };
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);                                      // tableau → variables
    ob_start();                                              // retenir l'affichage
    require __DIR__ . '/../templates/' . $gabarit . '.php';  // quel gabarit ?
    $contenu = ob_get_clean();                                   // récupérer l'affichage
    require __DIR__ . '/../templates/layout.php';          // la mise en page
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}