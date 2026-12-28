<?php
namespace App\Models;

use App\Core\Database;

use Throwable;
use DateTimeImmutable;

class Pret
{
    private const DUREE_MAX_JOURS = 30;

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT id, equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $emprunteur = trim((string)($valeurs['emprunteur'] ?? ''));
        $email = trim((string)($valeurs['email'] ?? ''));
        $equipement = (int)($valeurs['equipement'] ?? 0);
        $date_sortie = (string)($valeurs['date_sortie'] ?? '');
        $date_retour = (string)($valeurs['date_retour'] ?? '');

        $erreurs = [];

        if ($emprunteur === '') {
            $erreurs[] = "Le nom de l'emprunteur est requis.";
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Un e-mail valide est requis.";
        }

        if ($equipement <= 0) {
            $erreurs[] = "Veuillez sélectionner un équipement.";
        }

        if ($date_sortie === '') {
            $erreurs[] = "La date de sortie est requise.";
        }

        if ($date_retour === '') {
            $erreurs[] = "La date de retour est requise.";
        }

        $sortie = $date_sortie !== '' ? DateTimeImmutable::createFromFormat('Y-m-d', $date_sortie) : false;
        $retour = $date_retour !== '' ? DateTimeImmutable::createFromFormat('Y-m-d', $date_retour) : false;

        if ($date_sortie !== '' && (!$sortie || $sortie->format('Y-m-d') !== $date_sortie)) {
            $erreurs[] = "La date de sortie est invalide.";
        }

        if ($date_retour !== '' && (!$retour || $retour->format('Y-m-d') !== $date_retour)) {
            $erreurs[] = "La date de retour est invalide.";
        }

        if ($sortie && $retour && $sortie->format('Y-m-d') === $date_sortie && $retour->format('Y-m-d') === $date_retour) {
            $sortie = $sortie->setTime(0, 0, 0);
            $retour = $retour->setTime(0, 0, 0);

            if ($retour < $sortie) {
                $erreurs[] = "La date de retour ne peut pas être avant la date de sortie.";
            } else {
                $dureeJours = (int)$sortie->diff($retour)->days;
                if ($dureeJours > self::DUREE_MAX_JOURS) {
                    $erreurs[] = sprintf(
                        "La durée d'un prêt ne peut pas dépasser %d jours.",
                        self::DUREE_MAX_JOURS
                    );
                }
            }
        }

        if ($equipement > 0 && !Equipement::estDisponible($equipement)) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        extract($valeurs);
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques]);

            $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
            $stmt->execute(['Prêté', $equipement]);
            $pdo->commit();

        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    public static function rendre(int $id): int|false
    {
        $pret = self::trouver($id);
        if ($pret === false) {
            return false;
        }

        $equipement = Equipement::trouver($pret['equipement_id']);
        if ($equipement === false) {return false;}

        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL');
            $stmt->execute([date('Y-m-d'), $id]);

            if ($stmt->rowCount() === 1) {
                $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
                $stmt->execute(['Disponible', $equipement['id']]);
            }

            $pdo->commit();
            return (int)$equipement['id'];
        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

        public static function enRetard(?string $dateReference = null): array
        {
            $today = $dateReference ?? date('Y-m-d');

            $sql = '
                SELECT
                    p.id,
                    p.equipement_id,
                    p.emprunteur,
                    p.email,
                    p.date_sortie,
                    p.date_retour_prevue,
                    p.date_retour_effective,
                    p.remarques,
                    e.reference,
                    e.designation
                FROM prets p
                INNER JOIN equipements e ON e.id = p.equipement_id
                WHERE p.date_retour_effective IS NULL
                AND p.date_retour_prevue < :today
                ORDER BY p.date_retour_prevue ASC, p.id ASC
            ';

            $stmt = Database::connexion()->prepare($sql);
            $stmt->execute([':today' => $today]);

            return $stmt->fetchAll();
    }

}