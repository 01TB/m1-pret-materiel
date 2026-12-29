<?php if ($erreurs): ?>
    <div class="alert alert-danger">
        <ul>
        <?php foreach ($erreurs as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<form action="<?= url('prets/nouveau') ?>" method="post">
    <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control"  type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="equipement">Équipement</label>
        <select name="equipement" id="equipement" class="form-select" required>
            <?php foreach ($equipements as $l): ?>
                <option value="<?= (int) $l['id'] ?>" <?= (int) $l['id'] === (int) $valeurs['equipement'] ? 'selected' : '' ?>>
                <?= e($l['reference']) ?>
                </option>
            <?php endforeach; ?>
            </select>
    </div>

    <div class="mb-3">
        <div class="row">
            <div class="col">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
            </div>
            <div class="col">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>