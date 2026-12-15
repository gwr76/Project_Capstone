const registerOverlay = document.getElementById("registerOverlay");
const openRegister = document.getElementById("openRegister");
const closeRegister = document.getElementById("closeRegister");
const backHomeRegister = document.getElementById("backHomeRegister");
const registerForm = document.getElementById("registerForm");
const registerPassword = document.getElementById("registerPassword");
const toggleRegisterPassword = document.getElementById("toggleRegisterPassword");
const successOverlay = document.getElementById("successOverlay");
const continueDashboard = document.getElementById("continueDashboard");
const loginFromRegister = document.getElementById("loginFromRegister");
const openRegisterFromLogin = document.getElementById("openRegisterFromLogin");
const registerLoginOverlay = document.getElementById("loginOverlay");
const termsOverlay = document.getElementById("termsOverlay");
const openTerms = document.getElementById("openTerms");
const closeTerms = document.getElementById("closeTerms");
const termsCloseBtn = document.getElementById("termsCloseBtn");
const termsAgreeBtn = document.getElementById("termsAgreeBtn");
const gmailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/i;

function showRegister() {
    if (registerOverlay) {
        registerOverlay.classList.add("active");
        registerOverlay.setAttribute("aria-hidden", "false");
    }
}

function hideRegister() {
    if (registerOverlay) {
        registerOverlay.classList.remove("active");
        registerOverlay.setAttribute("aria-hidden", "true");
    }
}

if (openRegister) {
    openRegister.addEventListener("click", showRegister);
}

if (closeRegister) {
    closeRegister.addEventListener("click", hideRegister);
}

if (backHomeRegister) {
    backHomeRegister.addEventListener("click", hideRegister);
}

if (registerOverlay) {
    registerOverlay.addEventListener("click", function (event) {
        if (event.target === registerOverlay) {
            hideRegister();
        }
    });
}

if (toggleRegisterPassword && registerPassword) {
    toggleRegisterPassword.addEventListener("click", function () {
        if (registerPassword.type === "password") {
            registerPassword.type = "text";
            toggleRegisterPassword.textContent = "◉";
        } else {
            registerPassword.type = "password";
            toggleRegisterPassword.textContent = "◎";
        }
    });
}

if (loginFromRegister) {
    loginFromRegister.addEventListener("click", function (event) {
        event.preventDefault();

        hideRegister();

        if (registerLoginOverlay) {
            registerLoginOverlay.classList.add("active");
            registerLoginOverlay.setAttribute("aria-hidden", "false");
        }
    });
}

if (openRegisterFromLogin) {
    openRegisterFromLogin.addEventListener("click", function (event) {
        event.preventDefault();

        if (registerLoginOverlay) {
            registerLoginOverlay.classList.remove("active");
            registerLoginOverlay.setAttribute("aria-hidden", "true");
        }

        showRegister();
    });
}

if (registerForm) {
    registerForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const email = document.getElementById("registerEmail")?.value.trim();
        const password = registerPassword?.value;
        const agreeTerms = document.getElementById("agreeTerms");
        const tombol = registerForm.querySelector("button[type=submit]");

        if (!email || !password) {
            alert("Silakan isi email dan password terlebih dahulu.");
            return;
        }

        if (!gmailRegex.test(email)) {
            alert("Email harus menggunakan format lengkap @gmail.com (contoh: nama@gmail.com).");
            return;
        }

        if (password.length < 6) {
            alert("Password minimal harus 6 karakter.");
            return;
        }

        if (!agreeTerms || !agreeTerms.checked) {
            alert("Silakan setujui syarat dan ketentuan terlebih dahulu.");
            return;
        }

        tombol.disabled = true;

        try {
            const { ok, data } = await apiPost("/register", { email, password });

            if (!ok) {
                alert(pesanError(data));
                return;
            }

            localStorage.setItem("emailBaruDaftar", email);
            registerForm.reset();
            hideRegister();

            if (successOverlay) {
                successOverlay.classList.add("active");
            } else {
                bukaLoginSetelahRegister();
            }
        } catch (err) {
            alert("Tidak bisa terhubung ke server.");
        } finally {
            tombol.disabled = false;
        }
    });
}

function bukaLoginSetelahRegister() {
    if (successOverlay) successOverlay.classList.remove("active");

    localStorage.removeItem("emailBaruDaftar");

    const inputEmailLogin = document.querySelector(".email-input");
    const inputPasswordLogin = document.querySelector(".password-input");

    if (inputEmailLogin) {
        inputEmailLogin.value = "";
        inputEmailLogin.setAttribute("autocomplete", "off");
    }

    if (inputPasswordLogin) {
        inputPasswordLogin.value = "";
        inputPasswordLogin.setAttribute("autocomplete", "new-password");
    }

    showLogin();
    inputEmailLogin?.focus();
}

if (continueDashboard) {
    continueDashboard.addEventListener("click", bukaLoginSetelahRegister);
}

document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        hideRegister();

        if (successOverlay) {
            successOverlay.classList.remove("active");
        }
    }
});

// POP UP SYARAT & KETENTUAN
function showTerms() {
    if (!termsOverlay) return;
    termsOverlay.classList.add("active");
    termsOverlay.setAttribute("aria-hidden", "false");
    termsOverlay.querySelector(".terms-body")?.scrollTo(0, 0);
}

function hideTerms() {
    if (!termsOverlay) return;
    termsOverlay.classList.remove("active");
    termsOverlay.setAttribute("aria-hidden", "true");
}

if (openTerms) {
    openTerms.addEventListener("click", function (event) {
        // Cegah link mencentang checkbox atau pindah halaman
        event.preventDefault();
        event.stopPropagation();
        showTerms();
    });
}

if (closeTerms) closeTerms.addEventListener("click", hideTerms);
if (termsCloseBtn) termsCloseBtn.addEventListener("click", hideTerms);

if (termsAgreeBtn) {
    termsAgreeBtn.addEventListener("click", function () {
        const agree = document.getElementById("agreeTerms");
        if (agree) agree.checked = true;
        hideTerms();
    });
}

if (termsOverlay) {
    termsOverlay.addEventListener("click", function (event) {
        if (event.target === termsOverlay) hideTerms();
    });
}