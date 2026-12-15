const API_URL = "/api/v3";
const HALAMAN_ROLE = {
    admin: "/admin/dashboard",
    penjual: "/penjual/dashboard",
    calon_penjual: "/pembeli/dashboard",
    pembeli: "/pembeli/dashboard",
};

async function apiPost(path, body) {
    const res = await fetch(API_URL + path, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
        },
        body: JSON.stringify(body),
    });

    let data = {};
    try {
        data = await res.json();
    } catch (e) { }

    return { ok: res.ok, status: res.status, data };
}

async function apiLogin(body) {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "";
    const res = await fetch("/auth/login", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            "X-CSRF-TOKEN": csrf,
        },
        body: JSON.stringify(body),
    });

    let data = {};
    try {
        data = await res.json();
    } catch (e) { }

    if (res.status === 419) {
        data = { message: "Sesi halaman kedaluwarsa. Muat ulang halaman lalu coba lagi." };
    }

    return { ok: res.ok, status: res.status, data };
}

function simpanSesi(data) {
    localStorage.setItem("token", data.access_token);
    localStorage.setItem("user", JSON.stringify(data.data));
}

function ambilToken() {
    return localStorage.getItem("token");
}

function ambilUser() {
    try {
        return JSON.parse(localStorage.getItem("user"));
    } catch (e) {
        return null;
    }
}

function pindahKeHalamanRole(user) {
    const role = user?.role || "pembeli";
    window.location.href = HALAMAN_ROLE[role] || HALAMAN_ROLE.pembeli;
}

function pesanError(data) {
    if (data?.errors) {
        const first = Object.values(data.errors)[0];
        if (first && first[0]) return first[0];
    }
    return data?.message || "Terjadi kesalahan, coba lagi.";
}

async function apiAuth(path, options = {}) {
    const res = await fetch(API_URL + path, {
        ...options,
        headers: {
            Accept: "application/json",
            Authorization: "Bearer " + ambilToken(),
            ...(options.headers || {}),
        },
    });
    if (res.status === 401) {
        localStorage.removeItem("token");
        localStorage.removeItem("user");
        window.location.href = "/index";
    }
    return res;
}

const LOGO_URL = "/images/v341_395.png";
const HALAMAN_MENU = {
    profil: "/pembeli/profil",
    pesanan: "/pembeli/pesanan",
    penjual: "/penjual/daftar",
};

function sudahLogin() {
    return !!ambilToken() && !!ambilUser();
}

function adalahPembeli(user) {
    return !!user && ["pembeli", "calon_penjual"].includes(user.role);
}

function segarkanNavbar() {
    const user = ambilUser();
    const login = sudahLogin() && adalahPembeli(user);

    const guest = document.querySelector(".auth-nav-buttons");
    const aksi = document.getElementById("navActions");

    if (guest) guest.style.display = login ? "none" : "";
    if (aksi) aksi.style.display = login ? "flex" : "none";
    if (!login || !user) return;

    const email = document.getElementById("profilEmail");
    if (email) {
        email.textContent = user.email;
        email.title = user.email;
    }

    const menuPenjual = document.getElementById("menuDaftarPenjual");
    if (menuPenjual) {
        menuPenjual.style.display = ["pembeli", "calon_penjual"].includes(user.role) ? "" : "none";
    }
}

async function sinkronUser() {
    if (!sudahLogin()) return;
    try {
        const res = await apiAuth("/profil");
        if (!res.ok) return;
        const json = await res.json();
        if (json?.data) {
            localStorage.setItem("user", JSON.stringify(json.data));
            segarkanNavbar();
        }
    } catch (e) { }
}

function tampilkanSambutan() {
    let toast = document.getElementById("welcomeToast");

    if (!toast) {
        toast = document.createElement("div");
        toast.id = "welcomeToast";
        toast.className = "welcome-toast";
        toast.setAttribute("role", "status");
        toast.innerHTML =
            '<button type="button" class="welcome-toast-close" aria-label="Tutup">X</button>' +
            '<div class="welcome-toast-content">' +
            '<span class="welcome-toast-text">SELAMAT DATANG DI</span>' +
            '<img class="welcome-toast-logo" src="' + LOGO_URL + '" alt="NEXAKUN" />' +
            "</div>";
        document.body.appendChild(toast);
        toast.querySelector(".welcome-toast-close").addEventListener("click", () => {
            toast.classList.remove("show");
        });
    }

    requestAnimationFrame(() => toast.classList.add("show"));
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove("show"), 4500);
}

function sesudahLogin() {
    const user = ambilUser();
    pindahKeHalamanRole(user);
}

async function logout(redirect = false) {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "";
    try {
        await fetch("/auth/logout", {
            method: "POST",
            headers: {
                Accept: "application/json",
                Authorization: "Bearer " + ambilToken(),
                "X-CSRF-TOKEN": csrf,
            },
        });
    } catch (e) { }

    localStorage.removeItem("token");
    localStorage.removeItem("user");

    if (redirect) {
        window.location.href = "/index";
        return;
    }

    segarkanNavbar();
    document.querySelectorAll(".profile-menu").forEach((m) => m.classList.remove("show"));
}

document.addEventListener("DOMContentLoaded", () => {
    segarkanNavbar();
    sinkronUser();

    const param = new URLSearchParams(window.location.search);
    if (!sudahLogin()) {
        if (param.get("login") === "1" && typeof showLogin === "function") showLogin();
        if (param.get("register") === "1" && typeof showRegister === "function") showRegister();
    }

    const menuProfil = document.getElementById("profilMenu");
    const menuNotif = document.getElementById("notifMenu");

    function toggle(menu, lainnya) {
        if (lainnya) lainnya.classList.remove("show");
        if (menu) menu.classList.toggle("show");
    }

    document.getElementById("btnProfil")?.addEventListener("click", (e) => {
        e.stopPropagation();
        toggle(menuProfil, menuNotif);
    });

    document.getElementById("btnNotif")?.addEventListener("click", (e) => {
        e.stopPropagation();
        toggle(menuNotif, menuProfil);
    });

    document.getElementById("btnLogout")?.addEventListener("click", logout);

    menuProfil?.querySelectorAll("a[data-menu]").forEach((link) => {
        link.addEventListener("click", (e) => {
            e.preventDefault();
            const tujuan = HALAMAN_MENU[link.dataset.menu];
            if (tujuan) {
                window.location.href = tujuan;
            } else {
                alert("Halaman " + link.textContent.trim() + " belum tersedia.");
            }
        });
    });

    document.addEventListener("click", (e) => {
        if (!e.target.closest(".nav-actions")) {
            menuProfil?.classList.remove("show");
            menuNotif?.classList.remove("show");
        }
    });
});