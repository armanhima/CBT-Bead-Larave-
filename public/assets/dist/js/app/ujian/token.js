$(function () {
    const clock = $('.countdown');
    if (clock.length) countdown(clock.data('time'));

    $('#exam-token-form').on('submit', function (event) {
        event.preventDefault();
        const form = $(this);
        const button = $('#btncek');
        const input = $('#token');
        const feedback = $('#token-feedback');
        const token = input.val().trim();
        if (button.prop('disabled')) return;
        if (!token) {
            input.attr('aria-invalid', 'true').trigger('focus');
            feedback.text('Masukkan token dari pengawas.');
            return;
        }

        input.attr('aria-invalid', 'false');
        feedback.text('Memeriksa token…');
        button.prop('disabled', true);

        $.post(form.attr('action'), { [form.data('id-field')]: form.data('exam-id'), token })
            .done(function (response) {
                if (response.status) {
                    window.location.assign(form.data('sheet-url') + '?key=' + response.key);
                    return;
                }
                feedback.text(response.msg || 'Token tidak dapat digunakan.');
                input.attr('aria-invalid', 'true').trigger('focus');
                button.prop('disabled', false);
            })
            .fail(function () {
                feedback.text('Token gagal diperiksa. Periksa koneksi lalu coba lagi.');
                button.prop('disabled', false);
            });
    });
});
