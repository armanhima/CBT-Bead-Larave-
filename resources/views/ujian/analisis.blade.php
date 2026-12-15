@extends('layouts.dashboard')

@section('content')
<div class="mb-4 flex flex-wrap gap-2">
    <a class="btn btn-default" href="{{ route('hasilujian.detail', $ujian->id_ujian) }}"><i data-lucide="arrow-left" aria-hidden="true"></i> Hasil ujian</a>
    <a class="btn btn-default" href="{{ route('hasilujian.export', [$ujian->id_ujian, 'mode' => 'detail']) }}"><i data-lucide="download" aria-hidden="true"></i> Unduh jawaban detail (CSV)</a>
</div>
<section class="card" aria-labelledby="item-analysis-title">
    <header class="card-header">
        <div>
            <h2 class="card-title" id="item-analysis-title">{{ $ujian->nama_ujian }}</h2>
            <p class="m-0 mt-1 text-sm text-muted">{{ $peserta }} peserta selesai · {{ $butir->count() }} butir dibagikan</p>
        </div>
    </header>
    <div class="card-body">
        @if ($butir->isEmpty())
            <p class="callout callout-info">Analisis tersedia setelah ada peserta yang menyelesaikan ujian pilihan ganda.</p>
        @else
            <p class="mb-4 text-sm text-muted">Setiap butir dihitung dari peserta selesai yang menerima soal tersebut. Persentase benar mencakup jawaban kosong jika kuncinya tersedia. Untuk hasil lama, perhitungan memakai kunci di bank soal saat ini.</p>
            <div class="table-responsive" tabindex="0" aria-label="Tabel analisis butir">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Butir soal</th>
                            <th scope="col">Peserta</th>
                            <th scope="col">Benar</th>
                            <th scope="col">Kunci</th>
                            @foreach ($opsi as $huruf)
                                <th scope="col">{{ $huruf }}</th>
                            @endforeach
                            <th scope="col">Kosong</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($butir as $item)
                            @php($persen = $item['dinilai'] ? 100 * $item['benar'] / $item['dinilai'] : null)
                            <tr>
                                <th scope="row" class="min-w-52 max-w-md whitespace-normal">
                                    <span class="block text-xs font-medium text-muted">ID {{ $item['id'] }}</span>
                                    {{ \Illuminate\Support\Str::limit($item['soal'], 170) }}
                                </th>
                                <td>{{ $item['peserta'] }}</td>
                                <td class="min-w-32">
                                    @if ($persen !== null)
                                        <strong>{{ number_format($persen, 1, ',', '.') }}%</strong>
                                        <span class="text-muted">({{ $item['benar'] }}/{{ $item['dinilai'] }})</span>
                                        <progress class="block h-2 w-24" max="100" value="{{ $persen }}" aria-label="Persentase benar soal {{ $item['id'] }}"></progress>
                                    @else
                                        <small class="text-muted">Kunci tidak tersedia</small>
                                    @endif
                                </td>
                                <td>{{ implode(' / ', array_keys($item['kunci'])) ?: '—' }}</td>
                                @foreach ($opsi as $huruf)
                                    <td @class(['font-bold' => isset($item['kunci'][$huruf])])>{{ $item['distribusi'][$huruf] }}</td>
                                @endforeach
                                <td>{{ $item['kosong'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
@endsection
