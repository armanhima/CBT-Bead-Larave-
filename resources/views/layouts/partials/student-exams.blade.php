<section class="card student-exams" aria-labelledby="exam-schedule-title">
    <header class="card-header">
        <h2 id="exam-schedule-title">Jadwal ujian</h2>
        <button type="button" onclick="reload_ajax()" class="btn btn-sm btn-default">
            <i class="fa fa-refresh" aria-hidden="true"></i> Muat ulang
        </button>
    </header>
    <div class="card-body">
        <div class="student-exam-meta">
            <span><i data-lucide="school" aria-hidden="true"></i> Kelas {{ $mhs->nama_kelas ?? '—' }}</span>
            @if (!empty($mhs->nama_jurusan))
                <span><i data-lucide="graduation-cap" aria-hidden="true"></i> {{ $mhs->nama_jurusan }}</span>
            @endif
            <span><i data-lucide="clock-3" aria-hidden="true"></i> <span class="live-clock">{{ now('Asia/Jakarta')->format('H:i:s') }}</span> WIB</span>
        </div>
        <div class="table-responsive">
            <table id="ujian" class="table table-striped table-hover" aria-labelledby="exam-schedule-title" data-exam-type="{{ $examType }}">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nama ujian</th>
                        <th scope="col">Mata pelajaran</th>
                        <th scope="col">Guru</th>
                        <th scope="col">Jumlah soal</th>
                        <th scope="col">Mulai dan durasi</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
