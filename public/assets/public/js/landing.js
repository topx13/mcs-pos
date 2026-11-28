(() => {
    'use strict';

    const form = document.getElementById('trackingForm');
    if (!form) return;

    const input = document.getElementById('trackingToken');
    const error = document.getElementById('trackingError');

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        const noServis = input.value.trim().toUpperCase();
        const valid = /^MCS-SRV-\d{4,}$/.test(noServis);

        if (!valid) {
            input.classList.add('is-invalid');
            error.textContent = 'Masukkan nomor servis dengan format MCS-SRV-00001.';
            error.hidden = false;
            return;
        }

        input.classList.remove('is-invalid');
        error.hidden = true;

        const baseUrl = form.dataset.baseUrl.replace(/\/$/, '');
        window.location.assign(baseUrl + '/' + encodeURIComponent(noServis));
    });

    input.addEventListener('input', () => {
        input.value = input.value.toUpperCase();
        input.classList.remove('is-invalid');
        error.hidden = true;
    });
})();
