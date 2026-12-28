<?php
namespace App\Core;

class Request
{
    public function methode(): string
    {
        return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    }

    public function chemin(): string
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $chemin = (string) (parse_url($uri, PHP_URL_PATH) ?? '/');
        $chemin = rtrim($chemin, '/');

        return $chemin === '' ? '/' : $chemin;
    }

    public function get(string $cle): string
    {
        return trim((string) ($_GET[$cle] ?? ''));
    }

    public function post(string $cle): string
    {
        return trim((string) ($_POST[$cle] ?? ''));
    }
}
