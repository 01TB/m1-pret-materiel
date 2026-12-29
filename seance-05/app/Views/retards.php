<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Prêts en retard</h2>
    <a href="<?= url('equipements') ?>" class="btn btn-outline-secondary">Retour aux équipements</a>
</div>

<?php if (empty($prets)): ?>
    <div class="alert alert-success">Aucun prêt en retard à ce jour.</div>
<?php else: ?>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Équipement</th>
                <th>Emprunteur</th>
                <th>Contact</th>
                <th>Sortie</th>
                <th>Retour prévu</th>
                <th>Retard</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prets as $pret): ?>
                <?php
                    $joursRetard = (int) (new DateTimeImmutable($pret['date_retour_prevue']))
                        ->diff(new DateTimeImmutable($today))
                        ->days;
                ?>
                <tr>
                    <td>
                        <a href="<?= url('equipements/' . (int) $pret['equipement_id']) ?>">
                            <?= e($pret['reference']) ?> — <?= e($pret['designation']) ?>
                        </a>
                    </td>
                    <td><?= e($pret['emprunteur']) ?></td>
                    <td><?= e($pret['email']) ?></td>
                    <td><?= e($pret['date_sortie']) ?></td>
                    <td class="text-danger fw-semibold"><?= e($pret['date_retour_prevue']) ?></td>
                    <td><span class="badge bg-danger"><?= $joursRetard ?> j</span></td>
                    <td>
                        <form method="post" action="<?= url('prets/' . (int) $pret['id'] . '/retour') ?>">
                            <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
