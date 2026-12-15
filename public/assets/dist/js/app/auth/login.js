(function () {
    const form = document.querySelector('#login');
    const message = document.querySelector('#infoMessage');
    const submit = document.querySelector('#submit');
    const submitText = submit.querySelector('[data-submit-text]');

    function setError(input, error) {
        input.closest('.form-group').classList.toggle('has-error', Boolean(error));
        input.setAttribute('aria-invalid', String(Boolean(error)));
        document.getElementById(input.getAttribute('aria-describedby')).textContent = error;
    }

    function setMessage(variant, text) {
        message.className = 'auth-message callout callout-' + variant;
        message.textContent = text;
    }

    form.addEventListener('input', function (event) {
        if (event.target.hasAttribute('aria-describedby')) setError(event.target, '');
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (submit.disabled) return;
        message.className = 'auth-message';
        message.textContent = '';
        submit.disabled = true;
        submitText.textContent = 'Memeriksa…';

        try {
            const data = await postStudentData(form.action, new FormData(form));
            if (data.status) {
                window.location.assign(form.dataset.dashboard);
                return;
            }

            ['identity', 'password'].forEach(function (field) {
                setError(form.elements[field], (data.invalid && data.invalid[field]) || '');
            });
            if (data.failed) setMessage('danger', data.failed);
            const invalid = form.querySelector('[aria-invalid="true"]');
            if (invalid) invalid.focus();
        } catch {
            setMessage('danger', 'Gagal masuk. Periksa koneksi lalu coba lagi.');
        }

        submit.disabled = false;
        submitText.textContent = 'Masuk';
    });
})();
