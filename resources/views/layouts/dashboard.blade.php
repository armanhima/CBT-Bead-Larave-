<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ?? 'CBT SMK PGRI 2 KEDIRI' }}</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/back/logosmkpgri2.ico') }}">

    <!-- Required CSS -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/skins/skin-purple.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/pace/pace-theme-flash.css') }}">

    <!-- Datatables Buttons -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/css/buttons.bootstrap.min.css') }}">

    <!-- Textarea editor -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/codemirror/lib/codemirror.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/froala_editor/css/froala_editor.pkgd.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/froala_editor/css/froala_style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/froala_editor/css/themes/royal.min.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/mystyle.css') }}">

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<!-- Must Load First -->
<script src="{{ asset('assets/bower_components/jquery/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js') }}"></script>

<script type="text/javascript">
    let base_url = "{{ url('/') }}/";
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>

<body class="hold-transition skin-purple sidebar-mini">
<div class="wrapper">

    <header class="main-header">
        @include('layouts.partials.topmenu')
    </header>

    @include('layouts.partials.sidebar')

    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                {{ $judul ?? '' }}
                <small>{{ $subjudul ?? '' }}</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                <li class="active">{{ $judul ?? '' }}</li>
                <li class="active">{{ $subjudul ?? '' }}</li>
            </ol>
        </section>

        <section class="content container-fluid">
            @yield('content')
        </section>
    </div>

    <footer class="main-footer">
        <div class="pull-right hidden-xs">
            CBT SMK PGRI 2 KEDIRI 2024
        </div>
        <strong>Copyright &copy; 2024 By <a href="#">BeadGrup</a></strong>
    </footer>

</div>

<!-- Required JS -->
<script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

<!-- Datatables Buttons -->
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/buttons.bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/JSZip-2.5.0/jszip.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/pdfmake-0.1.36/pdfmake.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/pdfmake-0.1.36/vfs_fonts.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/buttons.colVis.min.js') }}"></script>

<script src="{{ asset('assets/bower_components/pace/pace.min.js') }}"></script>
<script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>

<!-- Textarea editor -->
<script src="{{ asset('assets/bower_components/codemirror/lib/codemirror.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/codemirror/mode/xml.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/froala_editor/js/froala_editor.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/ckeditor/ckeditor.js') }}"></script>

<!-- App JS -->
<script src="{{ asset('assets/dist/js/app/dashboard.js') }}"></script>

<script type="text/javascript">
    $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings) {
        return {
            "iStart": oSettings._iDisplayStart,
            "iEnd": oSettings.fnDisplayEnd(),
            "iLength": oSettings._iDisplayLength,
            "iTotal": oSettings.fnRecordsTotal(),
            "iFilteredTotal": oSettings.fnRecordsDisplay(),
            "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
            "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
        };
    };

    function ajaxcsrf() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                '_token': '{{ csrf_token() }}'
            }
        });
    }

    function reload_ajax() {
        table.ajax.reload(null, false);
    }
</script>
@stack('scripts')
</body>
</html>
