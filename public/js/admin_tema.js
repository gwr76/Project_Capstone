document.addEventListener("DOMContentLoaded", function () {
    const themeToggle = document.getElementById("themeToggle");
    const themeIcon = document.getElementById("themeIcon");

    // Ambil tema yang tersimpan
    const savedTheme = localStorage.getItem("admin-theme") || "dark";

    // Terapkan tema
    document.documentElement.setAttribute("data-theme", savedTheme);

    // Atur ikon berdasarkan tema
    function updateThemeIcon(theme) {
        if (theme === "light") {
            themeIcon.className = "fa-solid fa-moon";
            themeToggle.setAttribute("aria-label", "Aktifkan Dark Mode");
            themeToggle.setAttribute("title", "Aktifkan Dark Mode");
        } else {
            themeIcon.className = "fa-solid fa-sun";
            themeToggle.setAttribute("aria-label", "Aktifkan Light Mode");
            themeToggle.setAttribute("title", "Aktifkan Light Mode");
        }
    }

    updateThemeIcon(savedTheme);

    // Ganti tema ketika tombol diklik
    themeToggle.addEventListener("click", function () {
        const currentTheme =
            document.documentElement.getAttribute("data-theme");

        const newTheme = currentTheme === "dark" ? "light" : "dark";

        document.documentElement.setAttribute("data-theme", newTheme);

        localStorage.setItem("admin-theme", newTheme);

        updateThemeIcon(newTheme);
    });
});