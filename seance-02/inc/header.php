<header>
    <h1><?= e($titre ?? 'Accueil') ?></h1>
    <ul class="nav nav-pills nav-fill">
        <li class="nav-item">
            <a class="nav-link <?= $page === 'accueil' ? 'active' : '' ?>" <?= $page === 'accueil' ? 'aria-current="page"' : '' ?> href="./index.php">Accueil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $page === 'liste' ? 'active' : '' ?>" <?= $page === 'liste' ? 'aria-current="page"' : '' ?> href="./liste.php">Équipements</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $page === 'formulaire' ? 'active' : '' ?>" <?= $page === 'formulaire' ? 'aria-current="page"' : '' ?> href="./formulaire.php">Nouveau prêt</a>
        </li>
        <li class="nav-item">
            <button id="themeToggle" type="button" class="btn btn-outline-secondary" aria-pressed="false">
                Mode sombre
            </button>
        </li>
    </ul>
</header>