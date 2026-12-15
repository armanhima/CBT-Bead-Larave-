(function () {
    const form = document.getElementById('change_password');
    if (!form) return;

    const submit = document.getElementById('btn-pass');
    const feedback = document.getElementById('password-feedback');

    form.addEventListener('reset', () => {
        form.querySelectorAll('.help-block').forEach(field => { field.textContent = ''; });
        form.querySelectorAll('[aria-invalid]').forEach(field => field.removeAttribute('aria-invalid'));
        feedback.hidden = true;
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (submit.disabled) return;
        submit.disabled = true;
        feedback.hidden = true;
        form.querySelectorAll('.help-block').forEach(field => { field.textContent = ''; });
        form.querySelectorAll('[aria-invalid]').forEach(field => field.removeAttribute('aria-invalid'));

        try {
            const data = await postStudentData(form.action, new FormData(form));
            if (data.status) form.reset();
            for (const field of ['old', 'new', 'new_confirm']) {
                const error = data.errors && data.errors[field];
                if (error) {
                    form.elements[field].setAttribute('aria-invalid', 'true');
                    form.elements[field].nextElementSibling.textContent = Array.isArray(error) ? error[0] : error;
                }
            }
            feedback.className = 'callout callout-' + (data.status ? 'success' : 'danger');
            feedback.textContent = data.status ? 'Kata sandi berhasil diganti.' : (data.msg || 'Periksa kembali kata sandi yang dimasukkan.');
        } catch {
            feedback.className = 'callout callout-danger';
            feedback.textContent = 'Gagal mengganti kata sandi. Periksa koneksi lalu coba lagi.';
        } finally {
            feedback.hidden = false;
            submit.disabled = false;
        }
    });
})();
