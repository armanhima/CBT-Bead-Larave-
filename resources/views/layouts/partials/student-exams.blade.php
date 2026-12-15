<section class="card student-exams" aria-labelledby="exam-schedule-title">
    <header class="card-header">
        <h2 id="exam-schedule-title">Jadwal ujian</h2>
        <div>
            <a href="{{ route('panduan', 'siswa') }}#cari-dan-mulai-ujian" class="btn btn-sm btn-default">Panduan ujian</a>
            <a href="{{ request()->fullUrl() }}" class="btn btn-sm btn-default">Muat ulang</a>
        </div>
    </header>
    <div class="card-body">
        <div class="student-exam-meta">
            <span><i data-lucide="school" aria-hidden="true"></i> Kelas {{ $mhs->nama_kelas ?? '—' }}</span>
            @if (!empty($mhs->nama_jurusan))
                <span><i data-lucide="graduation-cap" aria-hidden="true"></i> {{ $mhs->nama_jurusan }}</span>
            @endif
            <span><i data-lucide="clock-3" aria-hidden="true"></i> <span class="live-clock">{{ now('Asia/Jakarta')->format('H:i:s') }}</span> WIB</span>
        </div>
        @if ($mhs)
            <form action="{{ route($examType.'.list') }}" class="exam-list-filter" method="get" role="search">
                <div>
                    <label for="exam-search">Cari ujian</label>
                    <input type="search" class="form-control" id="exam-search" name="q" maxlength="100" value="{{ $search }}" placeholder="Nama, mapel, guru">
                </div>
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <details class="exam-list-options" data-exam-list-options open>
                    <summary>Urutan dan jumlah per halaman</summary>
                    <div class="exam-list-options-fields">
                        <div>
                            <label for="exam-sort">Urutkan</label>
                            <select class="form-control" id="exam-sort" name="sort">
                                <option value="nama" @selected($sort === 'nama')>Nama ujian</option>
                                <option value="jadwal" @selected($sort === 'jadwal')>Jadwal mulai</option>
                                <option value="pelajaran" @selected($sort === 'pelajaran')>Mata pelajaran</option>
                                <option value="guru" @selected($sort === 'guru')>Guru</option>
                                <option value="jumlah" @selected($sort === 'jumlah')>Jumlah soal</option>
                            </select>
                        </div>
                        <div>
                            <label for="exam-direction">Arah</label>
                            <select class="form-control" id="exam-direction" name="arah">
                                <option value="asc" @selected($direction === 'asc')>Naik</option>
                                <option value="desc" @selected($direction === 'desc')>Turun</option>
                            </select>
                        </div>
                        <div>
                            <label for="exam-length">Per halaman</label>
                            <select class="form-control" id="exam-length" name="per_halaman">
                                @foreach ([10, 25, 50, 100] as $total)
                                    <option value="{{ $total }}" @selected($total === $perPage)>{{ $total }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </details>
            </form>
        @endif
        @forelse ($ujian ?? [] as $item)
            <article class="exam-list-item">
                <div>
                    <h3>{{ $item->{$nameColumn} }}</h3>
                    <p>{{ $item->nama_matkul }} · {{ $item->nama_dosen }}</p>
                    <p>{{ format_tanggal_id($item->mulai, 'd M Y') }} {{ date('H:i', strtotime($item->mulai)) }} WIB · {{ $item->durasi }} menit · {{ $item->{$questionColumn} }} soal</p>
                </div>
                @if ($item->ada > 0 && $item->bisa_lanjut <= 0)
                    <span class="badge">{{ $examType === 'ujian' ? 'Selesai' : 'Waktu habis' }}</span>
                @elseif ($item->ada > 0)
                    <a class="btn btn-primary btn-sm" href="{{ route($examType.'.lanjutkan', ['key' => $item->{$idColumn}]) }}">Lanjutkan ujian</a>
                @else
                    <a class="btn btn-primary btn-sm" href="{{ route($examType.'.token', $item->{$idColumn}) }}">Buka ujian</a>
                @endif
            </article>
        @empty
            <p class="callout callout-info">{{ $search !== '' ? 'Tidak ada ujian yang cocok dengan pencarian.' : 'Belum ada ujian untuk kelas Anda.' }}</p>
        @endforelse

        @if ($ujian?->hasPages())
            <nav class="exam-pagination" aria-label="Halaman daftar ujian">
                @if ($ujian->previousPageUrl())
                    <a class="btn btn-default btn-sm" href="{{ $ujian->previousPageUrl() }}">Sebelumnya</a>
                @endif
                <span>Halaman {{ $ujian->currentPage() }}</span>
                @if ($ujian->nextPageUrl())
                    <a class="btn btn-default btn-sm" href="{{ $ujian->nextPageUrl() }}">Berikutnya</a>
                @endif
            </nav>
        @endif
    </div>
</section>
