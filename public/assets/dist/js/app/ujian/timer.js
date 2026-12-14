let timerUjian = null;
function sisawaktu(waktu) {
    if (timerUjian) return;

    const clock = $('.sisawaktu');
    const sisa = Number(clock.data('sisa'));
    const deadline = Number.isFinite(sisa) ? Date.now() + sisa * 1000 : new Date(waktu).getTime();

    function update() {
        const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        clock.text(formatWaktu(seconds));
        clock.closest('.exam-clock').toggleClass('is-urgent', seconds <= 300);
        if (seconds > 0) return;

        clearInterval(timerUjian);
        if (typeof waktuHabis === 'function') waktuHabis();
    }

    timerUjian = setInterval(update, 250);
    update();
}

function formatWaktu(seconds) {
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor(seconds / 60) % 60;
    return [hours, minutes, seconds % 60].map(value => String(value).padStart(2, '0')).join(':');
}

function countdown(waktu) {
    const clock = $('.countdown');
    if (!clock.length) return;

    const sisa = Number(clock.data('sisa'));
    const target = Number.isFinite(sisa) ? Date.now() + sisa * 1000 : new Date(waktu).getTime();

    function update() {
        const seconds = Math.ceil((target - Date.now()) / 1000);
        if (seconds <= 0) {
            clearInterval(timer);
            window.location.reload();
            return;
        }

        const days = Math.floor(seconds / 86400);
        clock.text((days ? days + ' hari · ' : '') + formatWaktu(seconds % 86400));
    }

    const timer = setInterval(update, 1000);
    update();
}
