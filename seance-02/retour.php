<?php
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();
    $empruntId = (int) ($_POST['empruntId'] ?? 0);

    if ($empruntId === 0) {
        http_response_code(404);
        exit('Prêt introuvable.');
    }

    $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ?');
    $stmt->execute([$empruntId]);
    $equipementId = $stmt->fetchColumn();

    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($empruntId <= 0) {
            $erreurs[] = "Identifiant d'emprunt invalide.";
        }
        if (!empty($erreurs)) {
            header('Location: ./detail.php?id=' . (int) $empruntId . '&erreurs=' . urlencode(implode(', ', $erreurs)));
            exit;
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
            header('Location: detail.php?id=' . (int) $equipementId);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors du retour de l'équipement : " . $e->getMessage();
        }
    }
?>