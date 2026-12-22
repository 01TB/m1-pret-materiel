<?php
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT id, reference FROM equipements WHERE etat = ?');
    $stmt->execute(['Disponible']);
    $equipements = $stmt->fetchAll();

    $choisi = (int) ($_GET['equipement'] ?? 0);
    $erreurs = [];

    $emprunteur = '';
    $email = '';
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $emprunteur = trim($_POST['emprunteur'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $equipement = (int) ($_POST['equipement'] ?? 0);
        $choisi = $equipement;
        $date_sortie = $_POST['date_sortie'] ?? '';
        $date_retour = $_POST['date_retour'] ?? '';
        $remarques = trim($_POST['remarques'] ?? '');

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
        $stmt->execute([$choisi]);
        if ($stmt->fetchColumn() !== 'Disponible') {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        if (empty($erreurs)) {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques]);

                $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
                $stmt->execute(['Prêté', $equipement]);
                $pdo->commit();

                header('Location: detail.php?id=' . $equipement);
                exit;
            } catch (Throwable $ex) {
                $pdo->rollBack();
                throw $ex;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Prêt | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="container">
  <?php
    $titre = 'Nouveau prêt';
    $page = 'formulaire';
    require __DIR__ . '/inc/header.php';
  ?>

  <main>
    <?php if ($erreurs): ?>
        <div class="alert alert-danger">
            <ul>
            <?php foreach ($erreurs as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <h2>Nouveau prêt</h2>
    <form action="#" method="post">
        <div class="mb-3">
            <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
            <input class="form-control"  type="text" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="equipement">Équipement</label>
            <select name="equipement" id="equipement" class="form-select" required>
                <?php foreach ($equipements as $l): ?>
                    <option value="<?= (int) $l['id'] ?>" <?= (int) $l['id'] === $choisi ? 'selected' : '' ?>>
                    <?= e($l['reference']) ?>
                    </option>
                <?php endforeach; ?>
                </select>
        </div>

        <div class="mb-3">
            <div class="row">
                <div class="col">
                    <label class="form-label" for="date_sortie">Date de sortie</label>
                    <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
                </div>
                <div class="col">
                    <label class="form-label" for="date_retour">Retour prévu</label>
                    <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <?php include __DIR__ . '\inc\footer.php'; ?>
</body>
</html>