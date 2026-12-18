if (window.isSecureContext && 'serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js?v=2', { updateViaCache: 'none' })
            .catch(error => console.warn('Pendaftaran PWA NEXAKUN gagal.', error));
    }, { once: true });
}

const installButton = document.getElementById('installApp');
if (installButton) {
    const standalone = window.matchMedia('(display-mode: standalone)');
    const help = document.getElementById('installHelp');
    let installPrompt = null;
    let installed = false;

    function updateButton() {
        installButton.hidden = installed || standalone.matches || navigator.standalone === true;
    }

    function showInstructions() {
        const apple = /iPhone|iPad|iPod/.test(navigator.userAgent)
            || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        let steps;
        if (!window.isSecureContext) {
            steps = 'Buka NEXAKUN melalui HTTPS di browser untuk memasang aplikasi.';
        } else if (apple) {
            steps = 'Buka NEXAKUN di Safari. Ketuk Bagikan, lalu pilih Tambahkan ke Layar Utama. Aktifkan Buka sebagai App Web jika tersedia, lalu ketuk Tambah.';
        } else if (/Android/i.test(navigator.userAgent)) {
            steps = 'Di Chrome, ketuk ⋮ lalu pilih Instal dan buat pintasan atau Tambahkan ke layar utama. Pilih Instal. Jika sudah terpasang, cari NEXAKUN di daftar aplikasi, lalu tekan lama ikonnya dan seret ke layar utama.';
        } else {
            steps = 'Buka NEXAKUN di Chrome atau Edge. Pilih ikon instal di bilah alamat atau opsi instal aplikasi di menu browser.';
        }
        document.getElementById('installSteps').textContent = steps;
        if (typeof help.showModal === 'function') help.showModal();
        else window.alert(steps);
    }

    updateButton();
    standalone.addEventListener?.('change', updateButton);

    window.addEventListener('beforeinstallprompt', event => {
        if (installButton.hidden) return;
        event.preventDefault();
        installPrompt = event;
    });

    window.addEventListener('appinstalled', () => {
        installed = true;
        installPrompt = null;
        if (help.open) help.close();
        updateButton();
        if (/Android/i.test(navigator.userAgent) && !standalone.matches && help.showModal) {
            document.getElementById('installTitle').textContent = 'Pemasangan NEXAKUN';
            document.getElementById('installSteps').textContent = 'Tunggu hingga pemasangan selesai. Jika ikon belum muncul di layar utama, cari NEXAKUN di daftar aplikasi, lalu tekan lama ikonnya dan seret ke layar utama.';
            help.showModal();
        }
    });

    installButton.addEventListener('click', async () => {
        if (!installPrompt) {
            showInstructions();
            return;
        }

        // Browser hanya mengizinkan satu kali prompt untuk setiap event.
        const pending = installPrompt;
        installPrompt = null;
        installButton.disabled = true;
        try {
            const result = await pending.prompt();
            const choice = result ?? await pending.userChoice;
            if (choice?.outcome === 'accepted') installButton.hidden = true;
        } catch {
            showInstructions();
        } finally {
            installButton.disabled = false;
        }
    });
}
