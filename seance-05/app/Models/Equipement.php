<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if($recherche === '') {
            $stmt = Database::connexion()->prepare('SELECT * FROM equipements ORDER BY reference ASC');
            $stmt->execute();
            return $stmt->fetchAll();
        }
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference ASC');
        $stmt->execute([':recherche' => '%'.$recherche.'%']);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare('SELECT etat FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $etat = $stmt->fetchColumn();
        return $etat === 'Disponible';
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->prepare('SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat');
        $stmt->execute();
        $result = $stmt->fetchAll();
        $decompte = [];
        foreach ($result as $row) {
            $decompte[$row['etat']] = (int)$row['total'];
        }
        return $decompte;
    }
}
