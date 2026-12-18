if (window.isSecureContext && 'serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { updateViaCache: 'none' })
            .catch(error => console.warn('Pendaftaran PWA NEXAKUN gagal.', error));
    }, { once: true });
}
