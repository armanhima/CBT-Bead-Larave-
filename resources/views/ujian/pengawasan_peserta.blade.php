<section class="card" aria-labelledby="roster-title">
    <header class="card-header">
        <h2 class="card-title" id="roster-title">Peserta ujian</h2>
        <span class="text-sm text-muted">Data per {{ now('Asia/Jakarta')->format('H:i:s') }} WIB</span>
    </header>
    <div class="card-body">
        <dl class="mb-4 grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-6">
            @foreach ($status as $value => $label)
                <div class="rounded-md border border-[var(--border)] px-3 py-2">
                    <dt class="text-sm text-muted">{{ $label }}</dt>
                    <dd class="m-0 text-xl font-semibold tabular-nums">{{ $jumlah[$value] ?? 0 }}</dd>
                </div>
            @endforeach
        </dl>
        <div class="table-responsive" tabindex="0" aria-label="Tabel peserta ujian">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Siswa</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aktivitas terakhir</th>
                        @if ($pg)<th scope="col">Simpan terakhir</th>@endif
                        <th scope="col">Keluar tampilan</th>
                        <th scope="col">Pemulihan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peserta as $item)
                        <tr>
                            <th scope="row">
                                {{ $item->nama }}
                                <small class="block font-normal text-muted">{{ $item->nim }} · {{ $item->nama_kelas }}</small>
                            </th>
                            <td>
                                <span @class(['badge whitespace-nowrap', 'bg-green' => in_array($item->keadaan, ['aktif', 'selesai']), 'bg-yellow' => in_array($item->keadaan, ['terputus', 'pindah'])])>{{ $item->dikumpulkan_pada ? 'Sudah mengumpulkan' : $status[$item->keadaan] }}</span>
                                @if ($item->dikumpulkan_pada)
                                    <small class="block text-muted">{{ format_tanggal_id($item->dikumpulkan_pada, 'H:i:s') }} WIB</small>
                                @elseif ($item->keadaan === 'pindah')
                                    <small class="block text-muted">{{ now()->gte($item->pemulihan_kedaluwarsa) ? 'Kode kedaluwarsa' : 'Kode masih berlaku' }}</small>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">{{ $item->aktivitas_terakhir ? format_tanggal_id($item->aktivitas_terakhir, 'd/m H:i:s').' WIB' : '—' }}</td>
                            @if ($pg)
                                <td class="whitespace-nowrap">{{ $item->simpan_terakhir ? format_tanggal_id($item->simpan_terakhir, 'd/m H:i:s').' WIB' : '—' }}</td>
                            @endif
                            <td>
                                {{ $pg && (string) $ujian->status_curang !== '1' ? 'Nonaktif' : ($item->attempt_id ? $item->jumlah_keluar_tampilan : '—') }}
                                @if ($item->terakhir_keluar_tampilan)
                                    <small class="block whitespace-nowrap text-muted">{{ format_tanggal_id($item->terakhir_keluar_tampilan, 'H:i:s') }} WIB</small>
                                @endif
                            </td>
                            <td>
                                @if (in_array($item->keadaan, ['aktif', 'terputus', 'pindah']))
                                    <details class="mb-2">
                                        <summary class="cursor-pointer font-medium">Izinkan pindah perangkat <span class="sr-only">untuk {{ $item->nama }}</span></summary>
                                        <form class="mt-2 grid min-w-60 gap-2" method="post" action="{{ route('pengawasan.terbitkan', [$jenis, $id, $item->attempt_id]) }}">
                                            @csrf
                                            <label for="alasan-{{ $item->attempt_id }}">Alasan pemulihan</label>
                                            <input id="alasan-{{ $item->attempt_id }}" class="form-control" name="alasan" required minlength="5" maxlength="250">
                                            <p class="m-0 text-sm text-muted">Verifikasi siswa sebelum menerbitkan kode. Sesi lama langsung terkunci dan waktu ujian tetap berjalan.</p>
                                            <button type="submit" class="btn btn-primary btn-sm justify-self-start">Terbitkan kode</button>
                                        </form>
                                    </details>
                                @endif
                                @if ($item->attempt_id)
                                    <a href="{{ request()->fullUrlWithQuery(['riwayat' => $item->attempt_id]) }}">Riwayat <span class="sr-only">{{ $item->nama }}</span></a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $pg ? 6 : 5 }}">Tidak ada peserta yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $peserta->links() }}</div>
    </div>
</section>
