@extends('layouts.dashboard')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <form action="{{ route('soal.save') }}" method="post" enctype="multipart/form-data" id="formsoal">
            @csrf
            <input type="hidden" name="method" value="add">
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
                            <div class="form-group col-sm-12">
                                <label>Guru (Mata Pelajaran)</label>
                                @if ($user->isAdmin())
                                    <select name="dosen_id" required="required" id="dosen_id" class="select2 form-group" style="width:100% !important">
                                        <option value="" disabled selected>Pilih Guru</option>
                                        @foreach ($dosen as $d)
                                            <option value="{{ $d->id_dosen }}:{{ $d->matkul_id }}">{{ $d->nama_dosen }} ({{ $d->nama_matkul }})</option>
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
                                <label for="soal" class="control-label">Soal</label>
                                <div class="form-group">
                                    <input type="file" name="file_soal" class="form-control">
                                    <small class="help-block" style="color: #dc3545">@error('file_soal') {{ $message }} @enderror</small>
                                </div>
                                <div class="form-group">
                                    <textarea name="soal" id="soal" class="form-control ckeditor">{{ old('soal') }}</textarea>
                                    <small class="help-block" style="color: #dc3545">@error('soal') {{ $message }} @enderror</small>
                                </div>
                            </div>

                            @foreach (['a', 'b', 'c', 'd', 'e'] as $abj)
                                @php $ABJ = strtoupper($abj); @endphp
                                <div class="col-sm-12">
                                    <label for="file_{{ $abj }}">Jawaban {{ $ABJ }}</label>
                                    <div class="form-group">
                                        <input type="file" name="file_{{ $abj }}" class="form-control">
                                        <small class="help-block" style="color: #dc3545">@error('file_' . $abj) {{ $message }} @enderror</small>
                                    </div>
                                    <div class="form-group">
                                        <textarea name="jawaban_{{ $abj }}" id="jawaban_{{ $abj }}" class="form-control ckeditor">{{ old('jawaban_' . $abj) }}</textarea>
                                        <small class="help-block" style="color: #dc3545">@error('jawaban_' . $abj) {{ $message }} @enderror</small>
                                    </div>
                                </div>
                            @endforeach

                            <div class="form-group col-sm-12">
                                <label for="jawaban" class="control-label">Kunci Jawaban</label>
                                <select required="required" name="jawaban" id="jawaban" class="form-control select2" style="width:100%!important">
                                    <option value="" disabled selected>Pilih Kunci Jawaban</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                </select>
                                <small class="help-block" style="color: #dc3545">@error('jawaban') {{ $message }} @enderror</small>
                            </div>
                            <div class="form-group col-sm-12">
                                <label for="bab" class="control-label">Bab <small class="text-muted">(opsional)</small></label>
                                <input type="text" name="bab" id="bab" list="daftar_bab" maxlength="100" value="{{ old('bab') }}" class="form-control" placeholder="Misal: Bab 1 atau Pecahan" autocomplete="off">
                                <datalist id="daftar_bab">
                                    @foreach ($daftar_bab as $namaBab)
                                        <option value="{{ $namaBab }}">
                                    @endforeach
                                </datalist>
                                <small class="text-muted">Saat soal ujian diacak dan tidak semua soal dipakai, setiap siswa mendapat jumlah soal per bab yang sama.</small>
                            </div>
                            <div class="form-group col-sm-12">
                                <label for="bobot" class="control-label">Bobot Soal</label>
                                <input required="required" value="{{ old('bobot', 1) }}" type="number" name="bobot" placeholder="Bobot Soal" id="bobot" class="form-control">
                                <small class="help-block" style="color: #dc3545">@error('bobot') {{ $message }} @enderror</small>
                            </div>
                            <div class="form-group pull-right">
                                <a href="{{ route('soal.index') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Batal</a>
                                <button type="submit" id="submit" class="btn bg-purple"><i class="fa fa-save"></i> Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
