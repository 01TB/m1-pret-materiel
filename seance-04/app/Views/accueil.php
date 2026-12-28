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
            <span class="badge <?= classe_etat($eq['etat']) ?>">
            <?= e($eq['etat']) ?>
            </span>
        </td>
        <td><a class="btn btn-sm btn-outline-primary" href="<?= url('equipements/' . (int)$eq['id']) ?>">Voir</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>