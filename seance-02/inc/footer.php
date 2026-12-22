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