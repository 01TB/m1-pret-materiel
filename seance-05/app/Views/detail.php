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
<a href="<?= url('prets/nouveau') . '?equipement=' . (int) $equipement['id'] ?>" class="btn btn-success my-3">Emprunter</a>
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
            <form method="post" action="<?= url("prets/" . (int) $emprunt["id"] . "/retour") ?>">
                <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
            </form>
            <?php endif; ?>
        </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>