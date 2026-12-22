<?php
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();
    $id = (int) ($_GET['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    $erreurs = $GET['erreurs'] ?? '';
    $erreurs = $erreurs ? explode(', ', $erreurs) : [];

    if ($equipement === false) {
        http_response_code(404);
    }
    
    $stmt = $pdo->prepare('SELECT id, equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);
    $emprunts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="container">
  <header>
    <h1>Détails de l'équipement</h1>
    <ul class="nav nav-pills nav-fill">
      <li class="nav-item">
        <a href="./liste.php" class="nav-link" aria-current="page">Retour à la liste</a>
      </li>
      <li class="nav-item">
        <button id="themeToggle" type="button" class="btn btn-outline-secondary" aria-pressed="false">
            Mode sombre
        </button>
      </li>
    </ul>
  </header>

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
    <?php if ($equipement === false): ?>
      <div class="alert alert-danger">Équipement introuvable.</div>
    <?php else: ?>
      <div class="card" style="width: 30rem;">
          <div class="card-body">
              <div class="row">
                  <div class="col">
                      <p class="card-text"><strong>Référence :</strong> <?= e($equipement['reference']) ?></p>
                  </div>
                  <div class="col">
                      <p class="card-text"><strong>Désignation :</strong> <?= e($equipement['designation']) ?></p>
                  </div>
                  <div class="col">
                      <p class="card-text"><strong>État :</strong> <?= e($equipement['etat']) ?></p>
                  </div>
              </div>
          </div>
      </div>
      <?php if($equipement['etat'] === 'Disponible'): ?>
        <a href="./formulaire.php?equipement=<?= e($equipement['id']) ?>" class="btn btn-success my-3">Emprunter</a>
      <?php endif; ?>
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Emprunteur</th>
            <th>Période</th>
            <th>Retour effectif</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($emprunts as $emprunt): ?>
          <tr>
            <td><?= e($emprunt['emprunteur']) ?></td>
            <td><?= e($emprunt['date_sortie']) ?> - <?= e($emprunt['date_retour_prevue']) ?></td>
            <td><?= e($emprunt['date_retour_effective']) ?></td>
            <td>
              <?php if ($emprunt['date_retour_effective'] === null): ?>
                <form method="post" action="retour.php">
                  <input type="hidden" name="empruntId" value="<?= (int) $emprunt['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </main>

  <?php include __DIR__ . '\inc\footer.php'; ?>

</body>
</html>