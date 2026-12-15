function pantauAktivitasUjian(lembar, onSessionLost) {
    let hiddenAt = document.hidden ? Date.now() : null;
    let pending = false;
    let inFlight = false;
    let stopped = false;
    let timer;
    const notice = document.getElementById('exam-visibility-notice');

    function schedule() {
        clearTimeout(timer);
        if (!stopped && !document.hidden) {
            timer = setTimeout(report, 65000 + Math.random() * 20000);
        }
    }

    async function report() {
        if (stopped || inFlight || document.hidden) return;
        inFlight = true;
        const left = pending;
        pending = false;

        try {
            const response = await postStudentData(lembar.dataset.presenceUrl, {
                id: lembar.dataset.attempt,
                tanda: lembar.dataset.proof,
                keluar_tampilan: left
            });
            if (!response.status) pending = pending || left;
            if (response.selesai) stopped = true;
        } catch (error) {
            pending = pending || left;
            if ([401, 403, 409, 419].includes(error.status)) {
                stopped = true;
                onSessionLost(error);
            }
        } finally {
            inFlight = false;
            schedule();
        }
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            hiddenAt = Date.now();
            clearTimeout(timer);
            return;
        }

        if (notice && hiddenAt !== null && Date.now() - hiddenAt >= 3000) {
            pending = true;
            notice.textContent = 'Anda kembali ke lembar ujian. Tetap di halaman ini selama ujian berlangsung.';
        }
        hiddenAt = null;
        report();
    });

    window.addEventListener('online', report);
    window.addEventListener('pageshow', event => {
        if (event.persisted) report();
    });
    schedule();
}
