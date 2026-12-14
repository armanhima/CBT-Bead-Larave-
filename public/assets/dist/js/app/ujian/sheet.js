let currentQuestion = 1;
let saveQueue = Promise.resolve();
let retrySave = null;
let examClosed = false;
let finishing = false;

$(function () {
    const questions = $('.step');
    if (!questions.length) {
        $('.exam-actions, .exam-finish').hide();
        $('.exam-question-body').text('Belum ada soal untuk ditampilkan. Hubungi pengawas ujian.');
        return;
    }

    showQuestion(1);
    sisawaktu($('.sisawaktu').data('time'));
    $('#ujian').on('change', 'input[type=radio]', function () {
        simpan_sementara();
        saveAnswer();
    });
    $('[data-exam-step]').on('click', function () {
        showQuestion(currentQuestion + (this.dataset.examStep === 'next' ? 1 : -1), true);
    });
    $('.ragu_ragu').on('click', function () {
        const flag = $('#rg_' + currentQuestion);
        flag.val(flag.val() === 'Y' ? 'N' : 'Y');
        updateFlag();
        simpan_sementara();
        saveAnswer();
    });
    $('#tampil_jawaban').on('click', 'button[data-question]', function () {
        showQuestion(Number(this.dataset.question), true);
    });
});

function showQuestion(number, moveFocus = false) {
    const question = $('#widget_' + number);
    if (!question.length) return;

    currentQuestion = number;
    $('.step').hide();
    question.show();
    const isEssay = question.hasClass('hallo');
    $('#question-label').text(isEssay ? 'Esai' : 'Soal');
    $('#soalke').text(isEssay ? '' : number);
    $('.back').prop('disabled', number === 1);
    $('.next').prop('disabled', number === $('.step').length);
    updateFlag();
    simpan_sementara();

    if (moveFocus) {
        $('#question-title')[0].focus({ preventScroll: true });
        $('#question-title')[0].scrollIntoView({ block: 'nearest' });
    }
}

function updateFlag() {
    const flag = $('#rg_' + currentQuestion);
    $('.ragu_ragu').prop('disabled', !flag.length).attr('aria-pressed', String(flag.val() === 'Y'));
}

function simpan_sementara() {
    const buttons = [];
    let answered = 0;
    let questionCount = 0;

    $('.step').each(function (index) {
        const number = index + 1;
        const essay = this.classList.contains('hallo');
        const answer = $('input[name="opsi_' + number + '"]:checked').val();
        const flagged = $('#rg_' + number).val() === 'Y';
        if (!essay) questionCount++;
        if (answer) answered++;
        const status = flagged ? 'warning' : answer ? 'success' : 'default';
        const label = essay ? 'Esai' : 'Soal ' + number;
        const stateLabel = essay ? '' : flagged ? ', ragu-ragu' : answer ? ', terjawab' : ', belum dijawab';
        const button = $('<button>', {
            type: 'button',
            class: 'btn btn-' + status,
            'data-question': number,
            'aria-label': label + stateLabel,
            text: essay ? 'Esai' : number
        });
        if (number === currentQuestion) button.attr('aria-current', 'step');
        buttons.push(button);
    });

    const nav = $('#tampil_jawaban');
    const focusedQuestion = nav.find(':focus').data('question');
    nav.empty().append(buttons);
    if (focusedQuestion) nav.find('[data-question="' + focusedQuestion + '"]').trigger('focus');
    $('#exam-progress').text(answered + ' / ' + questionCount + ' terjawab');
    $('#exam-progress-bar').attr({ max: Math.max(1, questionCount), value: answered });
}

function examStatus(style, message) {
    $('#status_simpan').removeClass('bg-green bg-red bg-gray').addClass(style).text(message);
}

function persistAnswers() {
    const data = $('#ujian').serialize();
    const request = saveQueue.then(function () {
        if (examClosed) return { selesai: true };
        return $.ajax({ method: 'POST', url: base_url + 'ujian/simpan_satu', data, dataType: 'json' });
    });
    saveQueue = request.catch(function () {});
    return request;
}

function scheduleSaveRetry() {
    if (retrySave || examClosed) return;
    retrySave = setTimeout(function () {
        retrySave = null;
        saveAnswer();
    }, 5000);
}

async function saveAnswer() {
    if (examClosed || finishing) return;
    examStatus('bg-gray', 'Menyimpan…');
    try {
        const response = await persistAnswers();
        if (finishing || examClosed) return;
        if (response.status) {
            clearTimeout(retrySave);
            retrySave = null;
            examStatus('bg-green', 'Jawaban tersimpan');
        } else if (response.selesai) {
            closeExam(response.msg);
        } else {
            examStatus('bg-red', response.msg || 'Gagal menyimpan');
        }
    } catch {
        if (finishing || examClosed) return;
        examStatus('bg-red', 'Koneksi terputus. Mencoba menyimpan lagi…');
        scheduleSaveRetry();
    }
}

function closeExam(message) {
    if (examClosed) return;
    examClosed = true;
    const redirect = () => window.location.assign(base_url + 'ujian/list');
    if (message) Swal({ title: 'Ujian selesai', text: message, type: 'info', confirmButtonText: 'Kembali ke daftar ujian' }).then(redirect);
    else redirect();
}

async function selesai(automatic = false) {
    if (finishing || examClosed) return;
    finishing = true;
    const submit = $('.exam-finish');
    submit.prop('disabled', true);
    const examControls = document.querySelectorAll('.exam-question-body, .exam-actions, .exam-numbers');
    examControls.forEach(control => { control.inert = true; });
    examStatus('bg-gray', 'Mengirim jawaban…');

    try {
        const saved = await persistAnswers();
        if (saved.selesai) {
            closeExam(saved.msg);
            return;
        }
        if (!saved.status) throw new Error(saved.msg || 'Jawaban belum tersimpan.');

        const result = await $.post(base_url + 'ujian/simpan_akhir', { id: id_tes }, null, 'json');
        if (!result.status) throw new Error(result.msg || 'Jawaban belum terkirim.');
        closeExam(automatic ? 'Waktu habis. Jawaban Anda sudah terkirim.' : '');
    } catch {
        examStatus('bg-red', 'Gagal mengirim. Periksa koneksi lalu coba lagi.');
        if (automatic) setTimeout(() => selesai(true), 5000);
    } finally {
        finishing = false;
        submit.prop('disabled', examClosed);
        if (!examClosed && !automatic) examControls.forEach(control => { control.inert = false; });
    }
}

function waktuHabis() {
    selesai(true);
}

function simpan_akhir() {
    if (finishing || examClosed) return;
    const progress = $('#exam-progress-bar')[0];
    const remaining = progress.max - progress.value;
    Swal({
        title: 'Kumpulkan ujian?',
        text: remaining > 0 ? remaining + ' soal belum dijawab.' : 'Setelah dikumpulkan, jawaban tidak bisa diubah.',
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Lanjut mengerjakan',
        confirmButtonText: 'Kumpulkan'
    }).then(result => {
        if (result.value) selesai();
    });
}
