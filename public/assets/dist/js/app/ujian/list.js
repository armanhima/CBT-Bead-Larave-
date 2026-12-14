var table;

$(function () {
    const listing = $('#ujian');
    const examType = listing.data('exam-type');
    const essay = examType === 'ujianessay';
    const idKey = essay ? 'id_ujian_essay' : 'id_ujian';
    const text = $.fn.dataTable.render.text();

    table = listing.DataTable({
        processing: true,
        serverSide: true,
        searchDelay: 300,
        ajax: { url: base_url + examType + '/list_json', type: 'POST' },
        order: [[1, 'asc']],
        columns: [
            { data: idKey, orderable: false, searchable: false },
            { data: essay ? 'nama_ujian_essay' : 'nama_ujian', render: text },
            { data: 'nama_matkul', render: text },
            { data: 'nama_dosen', render: text },
            { data: essay ? 'jumlah_soal_essay' : 'jumlah_soal', render: text },
            { data: 'waktu' },
            {
                data: null,
                className: 'text-center',
                searchable: false,
                orderable: false,
                render: function (row) {
                    const id = Number(row[idKey]);
                    if (row.ada > 0 && row.bisa_lanjut <= 0) {
                        return '<span class="badge">' + (essay ? 'Waktu habis' : 'Selesai') + '</span>';
                    }
                    const resume = row.ada > 0;
                    const href = base_url + examType + (resume ? '/lanjutkanujian?key=' + id : '/token/' + id);
                    const title = resume ? 'Lanjutkan ujian' : 'Buka ujian';
                    return '<a class="btn btn-sm btn-primary" href="' + href + '">' + title + '</a>';
                }
            }
        ],
        rowCallback: function (row, data, index) {
            const page = this.api().page.info();
            $('td:eq(0)', row).text(page.start + index + 1);
        }
    });
});
