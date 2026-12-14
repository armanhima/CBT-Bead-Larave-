<form action="{{ $action }}" method="post" enctype="multipart/form-data" class="import-upload">
    @csrf
    <div class="form-group">
        <label for="import-file">File untuk diimpor</label>
        <input type="file" id="import-file" name="upload_file" class="form-control" accept="{{ $accept ?? '.xlsx,.xls,.csv' }}" aria-describedby="import-help" @error('upload_file') aria-invalid="true" @enderror required>
        <span id="import-help" class="help-block @error('upload_file') text-danger @enderror">
            @error('upload_file') {{ $message }} @else {{ $help ?? 'Gunakan format sesuai template yang tersedia.' }} @enderror
        </span>
    </div>
    <button name="preview" type="submit" class="btn btn-primary"><i data-lucide="eye" aria-hidden="true"></i> Pratinjau data</button>
</form>
