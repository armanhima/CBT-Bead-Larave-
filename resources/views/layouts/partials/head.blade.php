<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('assets/back/bead-mark.svg') }}">
@if ($management ?? false)
    <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/codemirror/lib/codemirror.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/froala_editor/css/froala_editor.pkgd.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/froala_editor/css/froala_style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/froala_editor/css/themes/royal.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('assets/bower_components/jquery/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        var base_url = @js(rtrim(url('/'), '/').'/');

        function ajaxcsrf() {
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            });
        }

        ajaxcsrf();
    </script>
@else
    @vite(['resources/css/student.css', 'resources/js/app.js'])
@endif
