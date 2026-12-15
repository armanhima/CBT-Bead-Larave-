(function () {
    const roster = document.getElementById('monitor-roster');
    const status = document.getElementById('monitor-refresh');
    const defaultStatus = status.textContent;
    const canRefresh = () => !document.hidden && !roster.querySelector('details[open]')
        && !roster.contains(document.activeElement) && !window.location.search.includes('riwayat=');

    async function refresh() {
        if (!canRefresh()) return;

        try {
            const response = await fetch(window.location.href, {
                headers: { 'X-Pengawasan': 'roster' },
                redirect: 'error',
                cache: 'no-store'
            });
            if (!response.ok) throw new Error('Pembaruan gagal');
            const html = await response.text();
            if (!canRefresh()) return;
            const table = roster.querySelector('.table-responsive');
            const scrollLeft = table ? table.scrollLeft : 0;
            roster.innerHTML = html;
            roster.querySelector('.table-responsive').scrollLeft = scrollLeft;
            if (status.textContent !== defaultStatus) status.textContent = defaultStatus;
        } catch {
            status.textContent = 'Pembaruan otomatis gagal. Periksa koneksi atau pilih Muat ulang.';
        }
    }

    setInterval(refresh, 25000);
})();
