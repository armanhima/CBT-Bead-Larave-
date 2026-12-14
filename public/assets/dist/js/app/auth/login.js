$(function () {
    const form = $('#login');
    const message = $('#infoMessage');
    const submit = $('#submit');
    const submitText = submit.find('[data-submit-text]');

    function setError(input, error) {
        input.closest('.form-group').toggleClass('has-error', Boolean(error));
        input.attr('aria-invalid', error ? 'true' : 'false');
        $('#' + input.attr('aria-describedby')).text(error);
    }

    function setMessage(variant, text) {
        message.attr('class', 'auth-message callout callout-' + variant).text(text);
    }

    form.on('input', 'input[aria-describedby]', function () {
        setError($(this), '');
    });

    form.on('submit', function (event) {
        event.preventDefault();
        if (submit.prop('disabled')) return;

        message.attr('class', 'auth-message').empty();
        submit.prop('disabled', true);
        submitText.text('Memeriksa…');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            dataType: 'json'
        }).done(function (data) {
            if (data.status) {
                window.location.assign(base_url + data.url);
                return;
            }
            ['identity', 'password'].forEach(function (field) {
                setError($('#' + field), data.invalid?.[field] || '');
            });
            if (data.failed) setMessage('danger', data.failed);
            form.find('[aria-invalid="true"]').first().trigger('focus');
        }).fail(function () {
            setMessage('danger', 'Gagal masuk. Periksa koneksi lalu coba lagi.');
        }).always(function (data) {
            if (data?.status === true) return;
            submit.prop('disabled', false);
            submitText.text('Masuk');
        });
    });
});
