(function () {
    const workspace = document.getElementById('exam-workspace');
    const activeQuestion = document.getElementById('exam-active-question');
    const questionTitle = document.getElementById('question-title');
    const questionLabel = document.getElementById('question-label');
    const questionNumber = document.getElementById('soalke');
    const nav = document.getElementById('tampil_jawaban');
    const progress = document.getElementById('exam-progress-bar');
    const progressLabel = document.getElementById('exam-progress');
    const status = document.getElementById('status_simpan');
    const previous = workspace.querySelector('.back');
    const next = workspace.querySelector('.next');
    const flag = workspace.querySelector('.ragu_ragu');
    const finish = workspace.querySelector('.exam-finish');
    const reload = document.getElementById('exam-reload');
    const storageKey = 'cbt-pending:' + workspace.dataset.draftKey;

    const questions = Array.from(workspace.querySelectorAll('template[data-exam-question]'), template => ({
        template,
        id: template.dataset.examQuestion,
        answer: template.dataset.answer || '',
        flagged: template.dataset.flag === 'Y'
    }));
    if (questions.length === 0) {
        activeQuestion.textContent = 'Belum ada soal untuk ditampilkan. Hubungi pengawas ujian.';
        workspace.querySelector('.exam-actions').hidden = true;
        finish.hidden = true;
        return;
    }

    const pending = new Map();
    let current;
    let answered = 0;
    let saveTimer;
    let submitTimer;
    let inFlight;
    let failures = 0;
    let finishing = false;
    let timedOut = false;
    let closed = false;
    let needsReload = false;
    const questionCount = questions.filter(question => question.id).length;

    function restorePending() {
        try {
            const saved = JSON.parse(sessionStorage.getItem(storageKey) || '{}');
            for (const question of questions) {
                const change = saved[question.id];
                if (!question.id || !change || !/^[A-E]?$/.test(change.jawaban) || !/^[YN]$/.test(change.ragu)) continue;
                question.answer = change.jawaban;
                question.flagged = change.ragu === 'Y';
                pending.set(question.id, change);
            }
        } catch {
            // The exam still works when browser storage is unavailable.
        }
    }

    function draftData() {
        const result = {};
        for (const [id, change] of pending) result[id] = change;
        return result;
    }

    function storePending() {
        try {
            if (pending.size) sessionStorage.setItem(storageKey, JSON.stringify(draftData()));
            else sessionStorage.removeItem(storageKey);
        } catch {
            // Keep pending answers in memory if browser storage is unavailable.
        }
    }

    function updateProgress() {
        progress.value = answered;
        progressLabel.textContent = answered + ' / ' + questionCount + ' terjawab';
    }

    function updateButton(question) {
        const state = question.flagged ? 'warning' : question.answer ? 'success' : 'default';
        const label = question.flagged ? ', ragu-ragu' : question.answer ? ', terjawab' : ', belum dijawab';
        question.button.className = 'btn btn-' + state;
        question.button.setAttribute('aria-label', question.id ? 'Soal ' + question.button.textContent + label : 'Esai');
    }

    function showQuestion(index, focus = false) {
        if (!questions[index]) return;
        if (current !== undefined) questions[current].button.removeAttribute('aria-current');
        current = index;
        const question = questions[index];
        question.button.setAttribute('aria-current', 'step');
        activeQuestion.replaceChildren(document.importNode(question.template.content, true));

        const choice = Array.from(activeQuestion.querySelectorAll('input[type="radio"]'))
            .find(input => input.value === question.answer);
        if (choice) choice.checked = true;

        questionLabel.textContent = question.id ? 'Soal' : 'Esai';
        questionNumber.textContent = question.id ? index + 1 : '';
        previous.disabled = index === 0 || finishing || timedOut;
        next.disabled = index === questions.length - 1 || finishing || timedOut;
        flag.disabled = !question.id || finishing || timedOut;
        flag.setAttribute('aria-pressed', String(question.flagged));
        if (focus) {
            questionTitle.focus({ preventScroll: true });
            questionTitle.scrollIntoView({ block: 'nearest' });
        }
    }

    function setStatus(style, label) {
        status.className = 'badge ' + style;
        status.textContent = label;
    }

    function queueSave(delay) {
        if (saveTimer || completing() || needsReload) return;
        saveTimer = setTimeout(() => {
            saveTimer = null;
            saveAnswers();
        }, delay);
    }

    function changeAnswer(question) {
        pending.set(question.id, { jawaban: question.answer, ragu: question.flagged ? 'Y' : 'N' });
        storePending();
        updateButton(question);
        updateProgress();
        if (!needsReload) setStatus('bg-gray', 'Perubahan belum tersimpan');
        queueSave(650);
    }

    function retryDelay() {
        return Math.min(15000, 2000 * (2 ** Math.min(failures, 3))) + Math.random() * 1500;
    }

    function needsNewSession(error) {
        if (![401, 403, 409, 419].includes(error.status)) return false;

        needsReload = true;
        reload.hidden = false;
        lockControls(true);
        setStatus('bg-red', error.status === 409
            ? 'Sesi ini sudah dikunci. Muat ulang atau hubungi pengawas.'
            : 'Muat ulang untuk memulihkan sesi ujian.');
        return true;
    }

    function closeExam(message) {
        closed = true;
        clearTimeout(saveTimer);
        clearTimeout(submitTimer);
        pending.clear();
        storePending();
        if (message) window.alert(message);
        window.location.assign(workspace.dataset.listUrl);
    }

    async function saveAnswers() {
        if (inFlight || completing() || needsReload || !pending.size) return;
        setStatus('bg-gray', 'Menyimpan…');
        const sent = new Map(pending);
        inFlight = postStudentData(workspace.dataset.saveUrl, {
            id: workspace.dataset.attempt, tanda: workspace.dataset.proof, perubahan: draftData()
        });

        try {
            const response = await inFlight;
            if (response.selesai) {
                closeExam(response.msg);
                return;
            }
            if (!response.status) throw new Error(response.msg);
            for (const [id, change] of sent) {
                if (pending.get(id) === change) pending.delete(id);
            }
            storePending();
            failures = 0;
            if (!finishing) {
                setStatus(pending.size ? 'bg-gray' : 'bg-green', pending.size ? 'Perubahan belum tersimpan' : 'Jawaban tersimpan');
            }
        } catch (error) {
            failures++;
            if (!finishing && !needsNewSession(error)) setStatus('bg-red', 'Jawaban belum terkirim. Mencoba lagi…');
        } finally {
            inFlight = null;
            if (pending.size) queueSave(failures ? retryDelay() : 0);
        }
    }

    function completing() {
        return closed || finishing || timedOut;
    }

    function lockControls(locked) {
        finish.disabled = locked || needsReload;
        for (const input of activeQuestion.querySelectorAll('input[type="radio"]')) input.disabled = locked;
        for (const question of questions) question.button.disabled = locked;
        previous.disabled = locked || current === 0;
        next.disabled = locked || current === questions.length - 1;
        flag.disabled = locked || !questions[current].id;
    }

    async function submitExam(automatic = false) {
        if (closed || finishing || needsReload) return;
        finishing = true;
        clearTimeout(saveTimer);
        saveTimer = null;
        clearTimeout(submitTimer);
        lockControls(true);
        setStatus('bg-gray', 'Mengirim jawaban…');

        try {
            if (inFlight) await inFlight.catch(() => {});
            if (closed) return;

            const response = await postStudentData(workspace.dataset.submitUrl, {
                id: workspace.dataset.attempt, tanda: workspace.dataset.proof, perubahan: draftData()
            });
            if (!response.status) throw new Error(response.msg);
            closeExam(response.msg || (automatic ? 'Waktu habis. Ujian sudah dikumpulkan.' : ''));
        } catch (error) {
            failures++;
            if (!needsNewSession(error)) {
                setStatus('bg-red', 'Jawaban belum terkirim. Periksa koneksi lalu coba lagi.');
                if (timedOut) submitTimer = setTimeout(() => submitExam(true), retryDelay());
            }
        } finally {
            finishing = false;
            if (!closed && !timedOut && !needsReload) {
                lockControls(false);
                if (pending.size) queueSave(retryDelay());
            }
        }
    }

    restorePending();
    const buttons = document.createDocumentFragment();
    questions.forEach((question, index) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.dataset.question = index;
        button.textContent = question.id ? index + 1 : 'Esai';
        question.button = button;
        if (question.answer) answered++;
        updateButton(question);
        buttons.appendChild(button);
    });
    nav.appendChild(buttons);
    updateProgress();
    showQuestion(0);
    if (pending.size) queueSave(0);

    activeQuestion.addEventListener('change', event => {
        if (completing() || event.target.name !== 'jawaban') return;
        const question = questions[current];
        if (!question.answer) answered++;
        question.answer = event.target.value;
        changeAnswer(question);
    });
    flag.addEventListener('click', () => {
        if (completing() || !questions[current].id) return;
        const question = questions[current];
        question.flagged = !question.flagged;
        flag.setAttribute('aria-pressed', String(question.flagged));
        changeAnswer(question);
    });
    previous.addEventListener('click', () => showQuestion(current - 1, true));
    next.addEventListener('click', () => showQuestion(current + 1, true));
    nav.addEventListener('click', event => {
        const button = event.target.closest('[data-question]');
        if (button) showQuestion(Number(button.dataset.question), true);
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) saveAnswers();
    });
    window.addEventListener('online', () => {
        if (timedOut) submitExam(true);
        else saveAnswers();
    });
    reload.addEventListener('click', () => window.location.reload());
    pantauAktivitasUjian(workspace, error => {
        if (!closed) needsNewSession(error);
    });
    finish.addEventListener('click', () => {
        if (completing() || needsReload) return;
        const remaining = questionCount - answered;
        const message = remaining
            ? remaining + ' soal belum dijawab. Kumpulkan ujian?'
            : 'Kumpulkan ujian? Setelah dikumpulkan, jawaban tidak bisa diubah.';
        if (window.confirm(message)) submitExam();
    });
    runExamClock(document.querySelector('.sisawaktu'), () => {
        timedOut = true;
        submitExam(true);
    });
})();
