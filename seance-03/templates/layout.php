<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> - Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= url('css/style.css') ?>" rel="stylesheet">
</head>
<body class="container">
    <header>
        <h1><?= e($titre ?? 'Accueil') ?></h1>
        <ul class="nav nav-pills nav-fill">
            <li class="nav-item">
                <a class="nav-link <?= chemin_courant() === 'accueil' ? 'active' : '' ?>" <?= chemin_courant() === 'accueil' ? 'aria-current="page"' : '' ?> href="<?= url("") ?>">Accueil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= chemin_courant() === 'liste' ? 'active' : '' ?>" <?= chemin_courant() === 'liste' ? 'aria-current="page"' : '' ?> href="<?= url("equipements") ?>">Équipements</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= chemin_courant() === 'formulaire' ? 'active' : '' ?>" <?= chemin_courant() === 'formulaire' ? 'aria-current="page"' : '' ?> href="<?= url("prets/nouveau") ?>">Nouveau prêt</a>
            </li>
            <li class="nav-item">
                <button id="themeToggle" type="button" class="btn btn-outline-secondary" aria-pressed="false">
                    Mode sombre
                </button>
            </li>
        </ul>
    </header>

    <main>
        <?= $contenu ?>
    </main>

    <footer class="container text-center">
        <div class="row justify-content-md-center">
            <p class="h6">© 2026 ITUniversity</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const root = document.documentElement;
        const btn = document.getElementById("themeToggle");
        const saved = localStorage.getItem("bs-theme") || "light";

        const applyTheme = (theme) => {
            root.setAttribute("data-bs-theme", theme);
            btn.textContent = theme === "dark" ? "Mode clair" : "Mode sombre";
            btn.setAttribute("aria-pressed", String(theme === "dark"));
            localStorage.setItem("bs-theme", theme);
        };

        applyTheme(saved);
        btn.addEventListener("click", () => applyTheme(root.getAttribute("data-bs-theme") === "dark" ? "light" : "dark"));
    </script>
</body>
</html>