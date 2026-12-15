(function () {
    const clock = document.querySelector('.countdown');
    if (clock) runExamClock(clock, () => window.location.reload(), true);

    const form = document.querySelector('#exam-token-form');
    if (!form) return;
    const button = document.querySelector('#btncek');
    const input = document.querySelector('#token');
    const feedback = document.querySelector('#token-feedback');

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (button.disabled) return;
        const token = input.value.trim();
        if (!token) {
            input.setAttribute('aria-invalid', 'true');
            input.focus();
            feedback.textContent = 'Masukkan token dari pengawas.';
            return;
        }

        input.setAttribute('aria-invalid', 'false');
        feedback.textContent = 'Memeriksa token…';
        button.disabled = true;
        try {
            const response = await postStudentData(form.action, { [form.dataset.idField]: form.dataset.examId, token });
            if (response.status) {
                window.location.assign(form.dataset.sheetUrl + '?key=' + response.key);
                return;
            }
            feedback.textContent = response.msg || 'Token tidak dapat digunakan.';
            input.setAttribute('aria-invalid', 'true');
            input.focus();
        } catch {
            feedback.textContent = 'Token gagal diperiksa. Periksa koneksi lalu coba lagi.';
        }
        button.disabled = false;
    });
})();
