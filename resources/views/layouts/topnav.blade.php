<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ?? 'Ujian' }}</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/skins/skin-blue.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/mystyle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/pace/pace-theme-flash.css') }}">

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script src="{{ asset('assets/bower_components/jquery/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script type="text/javascript">
        var base_url = "{{ url('/') }}/";
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
</head>

<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper">

    <header class="main-header">
        @include('layouts.partials.topnav_menu')
    </header>

    <div class="content-wrapper">
        <div class="container">
            <section class="content-header">
                <h1>
                    {{ $judul ?? '' }}
                    <small>{{ $subjudul ?? '' }}</small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li><a href="{{ route('ujian.list') }}">{{ $judul ?? '' }}</a></li>
                    <li class="active">{{ $subjudul ?? '' }}</li>
                </ol>
            </section>

            <section class="content">
                @yield('content')
            </section>
        </div>
    </div>

    <footer class="main-footer">
        <div class="container">
            {{ format_tanggal_id() }}, <span class="live-clock">{{ date('H:i:s') }}</span>
            <div class="pull-right hidden-xs">
                <b>Ujian Online</b> v2
            </div>
        </div>
    </footer>
</div>

<script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/pace/pace.min.js') }}"></script>

<script type="text/javascript">
    var timerUjian = null;
    var ujianLengkap = false;

    function sisawaktu(t, ceklengkap) {
        if (ceklengkap == 'lengkap') {
            ujianLengkap = true;
        }
        if (timerUjian) {
            return;
        }
        var sisa = parseInt($('.sisawaktu').data('sisa'), 10);
        var deadline = isNaN(sisa) ? new Date(t).getTime() : new Date().getTime() + sisa * 1000;

        timerUjian = setInterval(function() {
            var dis = deadline - new Date().getTime();
            if (dis <= 0) {
                clearInterval(timerUjian);
                $('.sisawaktu').html('00:00:00');
                waktuHabis();
                return;
            }
            var h = Math.floor(dis / (1000 * 60 * 60));
            var m = Math.floor((dis % (1000 * 60 * 60)) / (1000 * 60));
            var s = Math.floor((dis % (1000 * 60)) / 1000);
            h = ("0" + h).slice(-2);
            m = ("0" + m).slice(-2);
            s = ("0" + s).slice(-2);
            var cd = h + ":" + m + ":" + s;
            $('.sisawaktu').html(cd);
            if (m < 59 && ujianLengkap) {
                $("#simpanterakhir,.selesai").show();
            }
        }, 250);
    }

    function countdown(t) {
        var sisa = parseInt($('.countdown').data('sisa'), 10);
        var target = isNaN(sisa) ? new Date(t).getTime() : new Date().getTime() + sisa * 1000;
        var x = setInterval(function() {
            var dis = target - new Date().getTime();
            if (dis <= 0) {
                clearInterval(x);
                location.reload();
                return;
            }
            var d = Math.floor(dis / (1000 * 60 * 60 * 24));
            var h = Math.floor((dis % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var m = Math.floor((dis % (1000 * 60 * 60)) / (1000 * 60));
            var s = Math.floor((dis % (1000 * 60)) / 1000);
            d = ("0" + d).slice(-2);
            h = ("0" + h).slice(-2);
            m = ("0" + m).slice(-2);
            s = ("0" + s).slice(-2);
            var cd = d + " Hari, " + h + " Jam, " + m + " Menit, " + s + " Detik ";
            $('.countdown').html(cd);
        }, 1000);
    }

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

    $(document).ready(function() {
        setInterval(function() {
            var date = new Date();
            var h = date.getHours(),
                m = date.getMinutes(),
                s = date.getSeconds();
            h = ("0" + h).slice(-2);
            m = ("0" + m).slice(-2);
            s = ("0" + s).slice(-2);

            var time = h + ":" + m + ":" + s;
            $('.live-clock').html(time);
        }, 1000);
    });
</script>
@stack('scripts')
</body>
</html>
