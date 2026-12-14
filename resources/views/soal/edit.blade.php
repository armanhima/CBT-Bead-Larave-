@extends('layouts.dashboard')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <form action="{{ route('soal.save') }}" method="post" enctype="multipart/form-data" id="formsoal">
            @csrf
            <input type="hidden" name="method" value="edit">
            <input type="hidden" name="id_soal" value="{{ $soal->id_soal }}">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">{{ $subjudul }}</h2>
                    <div class="card-tools pull-right">
                        <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-8 col-sm-offset-2">
                            <div class="row">
                                <div class="form-group col-sm-12">
                                    <label for="dosen_id" class="control-label">Dosen (Mata Kuliah)</label>
                                    @if ($user->isAdmin())
                                        @php $sdm = $soal->dosen_id . ':' . $soal->matkul_id; @endphp
                                        <select required="required" name="dosen_id" id="dosen_id" class="select2 form-group" style="width:100% !important">
                                            <option value="" disabled selected>Pilih Dosen</option>
                                            @foreach ($dosen as $d)
                                                @php $dm = $d->id_dosen . ':' . $d->matkul_id; @endphp
                                                <option {{ $sdm === $dm ? 'selected' : '' }} value="{{ $dm }}">{{ $d->nama_dosen }} ({{ $d->nama_matkul }})</option>
                                            @endforeach
                                        </select>
                                        <small class="help-block" style="color: #dc3545">@error('dosen_id') {{ $message }} @enderror</small>
                                    @else
                                        <input type="hidden" name="dosen_id" value="{{ $dosen->id_dosen ?? '' }}">
                                        <input type="hidden" name="matkul_id" value="{{ $dosen->matkul_id ?? '' }}">
                                        <input type="text" readonly="readonly" class="form-control" value="{{ ($dosen->nama_dosen ?? '') . ' (' . ($dosen->nama_matkul ?? '') . ')' }}">
                                    @endif
                                </div>

                                <div class="col-sm-12">
                                    <label for="soal" class="control-label text-center">Soal</label>
                                    <div class="row">
                                        <div class="form-group col-sm-3">
                                            <input type="file" name="file_soal" class="form-control">
                                            <small class="help-block" style="color: #dc3545">@error('file_soal') {{ $message }} @enderror</small>
                                            @if (! empty($soal->file))
                                                {!! tampil_media('uploads/bank_soal/' . $soal->file) !!}
                                            @endif
                                        </div>
                                        <div class="form-group col-sm-9">
                                            <textarea name="soal" id="soal" class="form-control ckeditor">{{ old('soal', $soal->soal) }}</textarea>
                                            <small class="help-block" style="color: #dc3545">@error('soal') {{ $message }} @enderror</small>
                                        </div>
                                    </div>
                                </div>

                                @foreach (['a', 'b', 'c', 'd', 'e'] as $abj)
                                    @php
                                        $ABJ = strtoupper($abj);
                                        $file = 'file_' . $abj;
                                        $opsi = 'opsi_' . $abj;
                                    @endphp
                                    <div class="col-sm-12">
                                        <label for="jawaban_{{ $abj }}" class="control-label text-center">Jawaban {{ $ABJ }}</label>
                                        <div class="row">
                                            <div class="form-group col-sm-3">
                                                <input type="file" name="{{ $file }}" class="form-control">
                                                <small class="help-block" style="color: #dc3545">@error($file) {{ $message }} @enderror</small>
                                                @if (! empty($soal->{$file}))
                                                    {!! tampil_media('uploads/bank_soal/' . $soal->{$file}) !!}
                                                @endif
                                            </div>
                                            <div class="form-group col-sm-9">
                                                <textarea name="jawaban_{{ $abj }}" id="jawaban_{{ $abj }}" class="form-control ckeditor">{{ old('jawaban_' . $abj, $soal->{$opsi}) }}</textarea>
                                                <small class="help-block" style="color: #dc3545">@error('jawaban_' . $abj) {{ $message }} @enderror</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="form-group col-sm-12">
                                    <label for="jawaban" class="control-label">Kunci Jawaban</label>
                                    <select required="required" name="jawaban" id="jawaban" class="form-control select2" style="width:100%!important">
                                        <option value="" disabled selected>Pilih Kunci Jawaban</option>
                                        @foreach (['A', 'B', 'C', 'D', 'E'] as $kunci)
                                            <option {{ $soal->jawaban === $kunci ? 'selected' : '' }} value="{{ $kunci }}">{{ $kunci }}</option>
                                        @endforeach
                                    </select>
                                    <small class="help-block" style="color: #dc3545">@error('jawaban') {{ $message }} @enderror</small>
                                </div>
                                <div class="form-group col-sm-12">
                                    <label for="bab" class="control-label">Bab <small class="text-muted">(opsional)</small></label>
                                    <input type="text" name="bab" id="bab" list="daftar_bab" maxlength="100" value="{{ old('bab', $soal->bab) }}" class="form-control" placeholder="Misal: Bab 1 atau Pecahan" autocomplete="off">
                                    <datalist id="daftar_bab">
                                        @foreach ($daftar_bab as $namaBab)
                                            <option value="{{ $namaBab }}">
                                        @endforeach
                                    </datalist>
                                    <small class="text-muted">Saat soal ujian diacak dan tidak semua soal dipakai, setiap siswa mendapat jumlah soal per bab yang sama.</small>
                                </div>
                                <div class="form-group col-sm-12">
                                    <label for="bobot" class="control-label">Bobot Nilai</label>
                                    <input required="required" value="{{ old('bobot', $soal->bobot) }}" type="number" step="0.01" name="bobot" placeholder="Bobot Soal" id="bobot" class="form-control">
                                    <small class="help-block" style="color: #dc3545">@error('bobot') {{ $message }} @enderror</small>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group pull-right">
                                        <a href="{{ route('soal.index') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" id="submit" class="btn bg-purple"><i class="fa fa-save"></i> Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
