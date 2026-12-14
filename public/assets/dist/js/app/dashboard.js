$(function () {
    $('form').on('reset', function () {
        const form = $(this);
        form.find('.help-block').text('');
        form.find('.form-group').removeClass('has-error has-success');
        setTimeout(function () {
            form.find('select').trigger('change');
        }, 0);
    });

    $('.select2').select2({ width: '100%' });

    $('.froala-editor').froalaEditor({
        theme: 'royal',
        quickInsertTags: null,
        toolbarButtons: ['fullscreen', '|', 'bold', 'italic', 'strikeThrough', 'underline', '|', 'align', 'insertTable', 'insertLink', 'formatOL', 'formatUL', '|', 'html']
    });
});
