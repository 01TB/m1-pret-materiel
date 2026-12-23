<?php

function action_liste(): void
{
    $pdo = connecter();

    $q = $_GET['q'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY designation');
    $stmt->execute(['%' . $q . '%']);
    vue('liste', ['equipements' => $stmt->fetchAll(), 'q' => $q], 'Liste des équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }
    
    $stmt = $pdo->prepare('SELECT id, equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);
    $emprunts = $stmt->fetchAll();

    vue('detail', ['equipement' => $equipement, 'emprunts' => $emprunts], "Détails de l'équipement {$equipement['designation']}");
}


function action_accueil(): void
{
    vue('accueil', ['nom' => 'Ana'], 'Accueil');
}

function action_formulaire(): void
{
    afficher_formulaire([
        'emprunteur' => '',
        'email' => '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
        'equipement' => (int) ($_GET['equipement'] ?? 0),   // présélection venant de l'URL
    ]);
}

function action_enregistrer(): void
{
    $valeurs = [
        'emprunteur' => trim($_POST['emprunteur'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'date_sortie' => trim($_POST['date_sortie'] ?? ''),
        'date_retour' => trim($_POST['date_retour'] ?? ''),
        'remarques' => trim($_POST['remarques'] ?? ''),
        'equipement' => (int) ($_POST['equipement'] ?? 0),
    ];

    extract($valeurs); // crée les variables $emprunteur, $email, $date_sortie, $date_retour, $remarques, $equipement

    $pdo = connecter();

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

        if ($date_sortie !== '' && $date_retour !== '' && $date_sortie > $date_retour) {
            $erreurs[] = "La date de retour ne peut pas être avant la date de sortie.";
        }

        $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
        $stmt->execute([$equipement]);
        if ($stmt->fetchColumn() !== 'Disponible') {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        if (!empty($erreurs)) {
            afficher_formulaire($valeurs, $erreurs);
            return;
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques]);

            $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
            $stmt->execute(['Prêté', $equipement]);
            $pdo->commit();

            rediriger('equipements/' . $equipement);
        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $empruntId = $id;

    $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ?');
    $stmt->execute([$empruntId]);
    $equipementId = $stmt->fetchColumn();

    if ($equipementId === false) {
        erreur(404, 'Prêt introuvable.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL');
        $stmt->execute([date('Y-m-d'), $empruntId]);

        if ($stmt->rowCount() === 1) {
            $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
            $stmt->execute(['Disponible', $equipementId]);
        }

        $pdo->commit();
        rediriger('equipements/' . $equipementId);
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }

}

function afficher_formulaire(array $valeurs, array $erreurs = []): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT id, reference FROM equipements WHERE etat = ?');
    $stmt->execute(['Disponible']);
    $equipements = $stmt->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs'     => $valeurs,
        'erreurs'     => $erreurs,
    ], 'Nouveau prêt');
}