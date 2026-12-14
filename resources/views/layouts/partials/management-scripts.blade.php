<script src="{{ asset('assets/bower_components/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/buttons.bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/JSZip-2.5.0/jszip.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/pdfmake-0.1.36/pdfmake.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/pdfmake-0.1.36/vfs_fonts.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/datatables.net-bs/plugins/Buttons-1.5.6/js/buttons.colVis.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/codemirror/lib/codemirror.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/codemirror/mode/xml.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/froala_editor/js/froala_editor.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/bower_components/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/dist/js/app/dashboard.js') }}"></script>
<script>
    $.extend(true, $.fn.dataTable.defaults, {
        language: {
            emptyTable: 'Belum ada data untuk ditampilkan.',
            zeroRecords: 'Tidak ada hasil yang cocok.',
            processing: 'Memuat data…',
            lengthMenu: 'Tampilkan _MENU_ baris',
            search: 'Cari',
            info: '_START_–_END_ dari _TOTAL_ data',
            infoEmpty: '0 data',
            infoFiltered: '(dari _MAX_ data)',
            paginate: { first: 'Awal', previous: 'Sebelumnya', next: 'Berikutnya', last: 'Akhir' }
        }
    });

    $.fn.dataTableExt.oApi.fnPagingInfo = function (settings) {
        return {
            iStart: settings._iDisplayStart,
            iEnd: settings.fnDisplayEnd(),
            iLength: settings._iDisplayLength,
            iTotal: settings.fnRecordsTotal(),
            iFilteredTotal: settings.fnRecordsDisplay(),
            iPage: Math.ceil(settings._iDisplayStart / settings._iDisplayLength),
            iTotalPages: Math.ceil(settings.fnRecordsDisplay() / settings._iDisplayLength)
        };
    };

    function reload_ajax() {
        table.ajax.reload(null, false);
    }
</script>
