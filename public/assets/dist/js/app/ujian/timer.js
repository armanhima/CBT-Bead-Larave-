function runExamClock(clock, onExpiry, includeDays = false) {
    const deadline = Date.now() + Number(clock.dataset.sisa) * 1000;
    const clockContainer = clock.closest('.exam-clock');
    let timer;

    function render() {
        clearTimeout(timer);
        const remaining = Math.max(0, deadline - Date.now());
        let seconds = Math.ceil(remaining / 1000);
        const days = includeDays ? Math.floor(seconds / 86400) : 0;
        if (includeDays) seconds %= 86400;
        const time = [Math.floor(seconds / 3600), Math.floor(seconds / 60) % 60, seconds % 60]
            .map(value => String(value).padStart(2, '0')).join(':');

        clock.textContent = (days ? days + ' hari · ' : '') + time;
        if (clockContainer) clockContainer.classList.toggle('is-urgent', remaining <= 300000);
        if (remaining === 0) {
            document.removeEventListener('visibilitychange', render);
            onExpiry();
            return;
        }
        timer = setTimeout(render, (remaining % 1000 || 1000) + 10);
    }

    document.addEventListener('visibilitychange', render);
    render();
}
