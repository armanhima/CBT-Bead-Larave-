@extends('layouts.dashboard')

@section('content')
<div class="card card-danger">
    <div class="card-header">
        <h2 class="card-title">Kosongkan Table</h2>
        <div class="card-tools pull-right">
            <button type="button" class="btn card-toggle" data-card-toggle aria-expanded="true" aria-label="Ciutkan panel"><i data-lucide="minus" aria-hidden="true"></i><i data-lucide="plus" aria-hidden="true"></i></button>
        </div>
    </div>
    <div class="card-body">
        <p>Semua data akan dihapus kecuali akun admin.</p>
        <button type="button" id="truncate" class="btn btn-danger">
            <i class="fa fa-trash"></i> Kosongkan Table
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function(){
        $('#truncate').on('click', function(e){
            e.preventDefault();

            Swal({
                text: "Kosongkan Table",
                title: "Anda yakin?",
                type: "question",
                showCancelButton: true,
                cancelButtonColor: '#dd4b39'
            }).then((result) => {
                if(result.value){
                    $(this).attr('disabled', 'disabled').text('Proses...');
                    var jqxhr = $.post('{{ route("settings.truncate") }}', function(response){
                        if(response.status){
                            Swal({
                                title: "Berhasil",
                                text: "Semua table sudah dikosongkan, kecuali akun Admin pada table user.",
                                type: "success",
                            });
                        }
                    });

                    jqxhr.done(function() {
                        $('#truncate').removeAttr('disabled').html('<i class="fa fa-trash"></i> Kosongkan Table');
                    });
                }
            });
        });
    });
</script>
@endpush
