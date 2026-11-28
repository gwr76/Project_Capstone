// Dipakai di halaman admin & penjual (yang tidak memuat auth.js).
// Mengubah semua tombol ".logout-link" menjadi logout sungguhan:
// matikan session + token di server, bersihkan localStorage, lalu ke /index.
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".logout-link").forEach(function (link) {
        link.addEventListener("click", async function (event) {
            event.preventDefault();

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "";
            const token = localStorage.getItem("token");

            try {
                await fetch("/auth/logout", {
                    method: "POST",
                    headers: {
                        Accept: "application/json",
                        "X-CSRF-TOKEN": csrf,
                        ...(token ? { Authorization: "Bearer " + token } : {}),
                    },
                });
            } catch (e) {}

            localStorage.removeItem("token");
            localStorage.removeItem("user");
            window.location.href = "/index";
        });
    });
});
