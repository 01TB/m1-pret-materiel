<h2>Équipements</h2>
<form method="get" action="<?= url('/equipements') ?>" class="d-flex gap-2 mb-3">
    <label class="visually-hidden" for="q">Désignation du matériel</label>
    <input class="form-control" type="search" id="q" name="q"
        placeholder="Rechercher"
        value="<?= e($q) ?>">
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
            <span class="badge <?= classe_etat($eq['etat']) ?>">
            <?= e($eq['etat']) ?>
            </span>
        </td>
        <td><a class="btn btn-sm btn-outline-primary" href="<?= url('equipements/' . (int)$eq['id']) ?>">Voir</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>