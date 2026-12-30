<?php

function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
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

function afficher(string $gabarit, array $donnees, string $titre): void
{
    Flight::render($gabarit, $donnees, 'contenu');   // contenu stocké, pas affiché
    Flight::render('layout', ['titre' => $titre]);
}

function erreur(int $code, string $message): void
{
    Flight::render('erreur', ['code' => $code, 'message' => $message], 'contenu');  // contenu stocké, pas affiché
    $page = Flight::view()->fetch('layout', ['titre' => 'Erreur']);
    Flight::halt($code, $page);                    // envoie ET arrête
}