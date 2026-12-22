<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

  $q = $_GET['q'] ?? '';
  $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY designation');
  $stmt->execute(['%' . $q . '%']);
  $equipements = $stmt->fetchAll();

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
  <?php
    $titre = 'Liste des équipements';
    $page = 'liste';
    require __DIR__ . '/inc/header.php';
  ?>

  <main>
    <h2>Équipements</h2>
    <form method="get" class="d-flex gap-2 mb-3">
      <label class="visually-hidden" for="q">Désignation du matériel</label>
      <input class="form-control" type="search" id="q" name="q"
            placeholder="Rechercher"
            value="<?= e($_GET['q'] ?? '') ?>">
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Désignation</th>
          <th>État</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td>
              <?php if ($eq['etat'] === 'Disponible'): ?>
                <span class="badge bg-success">Disponible</span>
              <?php elseif ($eq['etat'] === 'Prêté'): ?>
                <span class="badge bg-warning">Prêté</span>
              <?php elseif ($eq['etat'] === 'En panne'): ?>
                <span class="badge bg-danger">En panne</span>
              <?php else: ?>
                <span class="badge bg-light">Aucun équippement</span>
              <?php endif; ?>
            </td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

  <?php include __DIR__ . '\inc\footer.php'; ?>
</body>
</html>