# Excel dan Impor Soal

Gunakan panduan ini saat menulis soal dalam Microsoft Excel atau aplikasi spreadsheet yang dapat menyimpan **.xlsx**. Buat salinan file latihan, ganti isinya, lalu periksa hasilnya lewat pratinjau BeAD CBT sebelum menyimpan soal.

**Dalam panduan ini** · [Siapkan file](#siapkan-file) · [Posisi kolom pilihan ganda](#posisi-kolom-pilihan-ganda) · [Baris baru dalam satu sel](#baris-baru-dalam-satu-sel) · [ZIP dengan media](#zip-dengan-media) · [Impor soal esai](#impor-soal-esai) · [Pratinjau dan simpan](#pratinjau-dan-simpan) · [Perbaiki masalah](#perbaiki-masalah)

## Siapkan file

1. Mulai dari template yang sesuai atau file contoh berikut.
   - **Pilihan ganda.** [Unduh contoh XLSX dengan soal dua dan tiga baris](../../../public/assets/panduan/contoh-pilihan-ganda.xlsx). [Unduh template pilihan ganda dari aplikasi](../../../public/uploads/import/format/soal.xlsx).
   - **Esai.** [Unduh contoh XLSX esai dengan instruksi multibaris](../../../public/assets/panduan/contoh-esai.xlsx). [Unduh template esai lama dalam XLS](../../../public/uploads/import/format/formatessay.xls).
   - **Pilihan ganda bermedia.** [Unduh contoh paket ZIP dari aplikasi](../../../public/uploads/import/format/contoh_import_soal.zip). Ekstrak ke folder sendiri sebelum mengubah file.
2. Pilih **File → Save As/Simpan Sebagai**. Gunakan format **Excel Workbook (.xlsx)**. Contoh nama yang mudah dikenali adalah **Latihan-Pecahan-Kelas-XI.xlsx**.
3. Kerjakan pada **lembar pertama**. Biarkan judul kolom di **baris 1**. Mulai soal di **baris 2**. Setiap baris spreadsheet memuat satu soal. Kalimat lanjutan dari soal yang sama tetap berada di sel yang sama.
4. Seusai menyalin template, ganti semua baris contoh yang tidak akan dipakai. Jangan tambah judul besar di atas baris 1, menggabungkan sel data, menyelipkan kolom di tengah template, atau menyimpan hanya dengan mengganti nama ekstensi.
5. Buka halaman **Impor → Lihat ID**. Salin **ID Guru** dan **ID Matpel** yang sesuai ke kolom B dan C. Angka 1 pada file latihan adalah contoh. ID guru berbeda dari NIP dan ID mapel berbeda dari nama pelajaran. Kolom tetap diperlukan untuk pemeriksaan pratinjau. Saat guru menyimpan, aplikasi memakai guru dan mata pelajaran dari akun tersebut. Admin perlu mengisi ID pemilik yang tepat pada setiap baris.

[![Halaman Impor Soal yang menampilkan template, contoh ZIP, dan tempat memilih file](../../../public/assets/panduan/guru-impor-formulir.jpg)](../../../public/assets/panduan/guru-impor-formulir.jpg)

## Posisi kolom pilihan ganda

| Posisi tetap | Judul | Cara mengisi |
| --- | --- | --- |
| A | ID Soal | Pertahankan kolom pada tempatnya. Baris baru boleh dikosongkan karena ID dibuat oleh aplikasi. |
| B dan C | Guru, Matpel | Masukkan angka dari **Lihat ID**. |
| D | Bobot | Isi angka. Gunakan bobot yang disepakati untuk paket ujian, misalnya 10 untuk setiap soal pada paket 10 soal bernilai maksimum 100. |
| E dan F | File, Tipe File | Jika soal utama memakai media, tulis nama file beserta ekstensi di E. Biarkan F kosong karena tipenya dikenali dari ekstensi. |
| G | Soal | Isi pertanyaan, bacaan, atau petunjuk. Gunakan baris baru di sel ini jika diperlukan. Bila soal berbasis media saja, pastikan file di E benar-benar tersedia. |
| H sampai L | Opsi A sampai E | Isi pilihan sesuai jumlah opsi yang ditampilkan sekolah. Dalam tampilan lima opsi, periksa semua pilihan A–E. Bila pilihan hanya gambar, masukkan file di kolom media pasangannya. |
| M sampai Q | File A sampai E | Isi nama media untuk opsi A–E bila dipakai. Biarkan kosong untuk opsi teks biasa. Posisi M, N, O, P, Q berpasangan dengan H, I, J, K, L. |
| R | Jawaban | Tulis satu huruf A, B, C, D, atau E. Contoh **B** jika pilihan di kolom I benar. |
| S | Bab | Opsional. Gunakan judul **Bab** atau **Kategori** di baris 1 dan isi nama seperti **Pecahan**. Jika memakai format lama, tambahkan kolom ini di ujung. |

**Contoh pengisian satu baris.** Masukkan ID sekolah pada B2/C2, 10 pada D2, teks soal pada G2, jawaban A–E di H2–L2, B pada R2 jika opsi B benar, dan **Pecahan** di S2. Biarkan kolom media kosong untuk soal teks. Jika teks pertanyaan terdiri dari tiga kalimat atau tiga baris, semuanya tetap ada di **G2**. Soal kedua dimulai pada **baris 3**.

Aplikasi membaca posisi kolom inti. Mengganti teks judul **Opsi A** tidak memindahkan isi yang dibaca. Untuk **Bab/Kategori**, aplikasi mencari kata itu di baris judul. Menulis topik di kolom sembarang tanpa judul tersebut membuat bab tidak ikut dikenali.

## Baris baru dalam satu sel

1. Klik ganda sel pertanyaan, misalnya **G2** pada pilihan ganda atau **F2** pada esai. Di Excel Windows, tombol **F2** juga membuka mode edit.
2. Letakkan kursor tepat pada akhir baris pertama atau di tempat baris akan dipisah.
3. Tekan pintasan sesuai perangkat.
   - **Excel Windows atau Excel untuk web** · tekan **Alt + Enter**.
   - **Excel untuk Mac** · tekan **Control + Option + Return**.
   - **Excel di ponsel/tablet** · saat mengedit sel, ketuk dan tahan pada posisi pemisah, lalu pilih **New Line/Baris Baru** jika opsi tampil.
4. Ketik lanjutan tepat setelah pemisah. Ulangi pintasan untuk beberapa baris. Tekan **Enter** biasa setelah seluruh isi sel selesai.
5. Aktifkan **Home/Beranda → Wrap Text/Bungkus Teks** agar seluruh isi terlihat. Jika masih terpotong, sesuaikan tinggi baris. Wrap Text membantu tampilan Excel. Untuk pemisah yang ikut masuk ke BeAD CBT, sisipkan baris baru saat mengedit sel.
6. Klik kembali sel itu. Pastikan seluruh teks ada di alamat yang sama, misalnya G2. Jika baris kedua berada di **G3**, potong teks lanjutan lalu tempel setelah baris baru di G2.

Contoh isi satu sel G2.

    Perhatikan pernyataan berikut.
    1. Rina membaca setiap pagi.
    Apa kegiatan Rina?

[![Pratinjau XLSX dengan beberapa baris yang tetap berada dalam sel Soal yang sama](../../../public/assets/panduan/excel-baris-dalam-sel.png)](../../../public/assets/panduan/excel-baris-dalam-sel.png)

**Dari Word atau Google Docs.** Salin teks pertanyaan saja, masuk ke mode edit sel, lalu tempel. Jika ditempel saat belum mengedit sel, program dapat membagi isi ke baris atau kolom lain. Jika pembagiannya salah, batalkan dan tempel dari bilah formula atau ketik ulang baris baru. Periksa simbol matematika dan karakter khusus pada pratinjau.

**Karakter dan rumus soal.** Tulis kalimat sebagai teks. Untuk ekspresi yang diawali tanda sama dengan dan harus tampil sebagai tulisan, atur sel sebagai **Text** sebelum mengetik atau tambahkan apostrof di awal saat mengetik ke Excel. Jika menyalin keluaran rumus, gunakan **Paste Special → Values/Nilai** agar teks yang diperiksa sesuai yang diinginkan. BeAD CBT dapat membawa tebal, miring, garis bawah, coret, subscript, superscript, dan baris baru dari file Excel. Periksa hasilnya karena tidak semua tampilan spreadsheet, warna, atau tata letak sel diterapkan pada lembar ujian. Pilih **.xlsx** bila soal memerlukan format teks.

Rujukan pintasan. [Microsoft Support tentang baris baru di dalam sel Excel](https://support.microsoft.com/en-au/excel/start-a-new-line-of-text-inside-a-cell-in-excel)

## ZIP dengan media

Gunakan ZIP untuk **pilihan ganda** yang membawa gambar, audio, atau video dari komputer guru.

1. Siapkan file soal dan media. Pakai nama unik yang singkat, misalnya **jam-01.png** dan **rekaman-01.mp3**.
2. Isi **E** dengan nama media soal utama, atau isi salah satu kolom **M–Q** jika media tampil sebagai opsi. Contoh **File B** di kolom N diisi **jam-01.png**. File harus cocok dengan nama beserta ekstensinya.
3. Pilih satu file spreadsheet dan media yang benar-benar dirujuk. Di Windows, klik kanan lalu pilih **Compress to ZIP file** atau **Send to → Compressed (zipped) folder**. Di macOS, pilih file dalam Finder lalu klik kanan → **Compress/Kompres**. File media boleh berada di subfolder. Aplikasi mencocokkan nama file, jadi hindari dua media bernama sama meski berada di folder berbeda.
4. Unggah **ZIP** di halaman **Bank soal pilihan ganda → Impor**. Jangan sertakan file lain seperti .docx, .rar, atau .7z. Aplikasi menerima **jpg, jpeg, png, gif, bmp, mp3, wav, dan mp4** untuk media di dalam ZIP.
5. Periksa media di pratinjau. Mainkan cuplikan jika ada kontrol audio/video. Saat disimpan, nama yang tersimpan dapat diubah otomatis untuk mencegah bentrok.
6. Bila menggunakan **XLSX tanpa ZIP** dengan nama media yang sudah ada, unggah file ke bank soal melalui fasilitas yang tersedia dan rujuk nama file yang diberikan aplikasi. Jangan menaruh tautan drive sebagai pengganti nama file.

Contoh isi folder paket.

    soal-pecahan.xlsx
    gambar/jam-01.png
    audio/instruksi-01.mp3

Halaman impor pilihan ganda menampilkan batas unggah **50 MB**. Server dapat punya batas yang lebih kecil. Ekstraksi ZIP membatasi tiap file hingga **20 MB** dan total isi setelah dibuka hingga **200 MB**. Jika paket ditolak karena ukuran, kurangi media atau pecah menjadi beberapa paket.

## Impor soal esai

1. Buka **Bank soal esai → Impor**. Unduh template esai atau contoh XLSX esai di atas. Format yang diterima adalah **.xls, .xlsx, atau .csv**, dengan batas aplikasi **2 MB**. Gunakan XLSX untuk soal multibaris.
2. Pada lembar pertama, isi **B Guru**, **C Matpel**, dan **F Soal**. Pertahankan **A ID Soal**, **D File**, dan **E Tipe File** pada posisinya. Tambahkan **Bab/Kategori** sebagai kolom opsional di ujung.
3. Gunakan baris baru di sel **F**, misalnya F2. Tuliskan perintah lengkap dan pecah instruksi menjadi beberapa baris bila perlu.
4. Impor esai menyimpan teks. Bila dibutuhkan lampiran, sesudah impor buka soal di **Bank soal esai**, pilih **Edit**, lalu unggah lampiran melalui formulir itu.
5. Periksa bahwa semua soal terlihat di pratinjau, baru tekan **Impor**. Buka beberapa soal dari bank untuk memastikan teks dan bab sesuai.

## Pratinjau dan simpan

1. Buka **Bank soal pilihan ganda → Impor** atau **Bank soal esai → Impor**.
2. Pilih file di **File untuk diimpor**, lalu klik **Pratinjau data**. Periksa jumlah baris, isi soal dan opsi, bab, media, guru, serta mata pelajaran.
3. Pada pilihan ganda, periksa nomor baris yang ditandai merah. Cocokkan dengan baris di Excel, perbaiki salinannya, lalu unggah lagi. Periksa juga peringatan ZIP di atas tabel.
4. Setelah benar, klik **Impor … Soal** atau **Impor**. Menekan pratinjau saja belum menambah soal ke bank.
5. Buka daftar bank soal dan periksa hasil. Jangan mengimpor ulang file yang sama jika soal sudah tersimpan karena impor menambah baris baru. Untuk satu perbaikan, gunakan **Edit**.

[![Pratinjau aplikasi memperlihatkan teks soal yang masih terdiri dari beberapa baris](../../../public/assets/panduan/guru-impor-pratinjau.jpg)](../../../public/assets/panduan/guru-impor-pratinjau.jpg)

## Perbaiki masalah

| Pesan atau gejala | Apa yang diperiksa |
| --- | --- |
| **Data kosong** | Data harus berada di lembar pertama dan dimulai di baris 2. Pastikan judul ada di baris 1. |
| **Guru atau Mata Pelajaran BELUM DIISI** | Isi ID angka pada B dan C. Cocokkan lewat **Lihat ID**. |
| **Jawaban harus salah satu dari A, B, C, D, E** | Perbaiki kolom R. Gunakan satu huruf tanpa tanda kurung atau teks pilihan. |
| **Soal kosong** | Isi pertanyaan di G untuk pilihan ganda atau di F untuk esai. Bila pilihan ganda memakai media utama, periksa bahwa nama di E ditemukan. |
| **Opsi BELUM DIISI** | Lengkapi pilihan teks pada H–L atau pasang media opsi di M–Q. Periksa lagi opsi yang akan dilihat siswa. |
| **File tidak ditemukan** | Cocokkan judul file, ekstensi, dan isi ZIP. Gunakan nama yang unik. Unduh contoh ZIP untuk membandingkan susunan folder. |
| **Teks turun menjadi soal baru** | Pindahkan teks lanjutan kembali ke sel soal sebelumnya. Sisipkan baris baru saat mengedit sel. |
| **Pilihan atau kunci masuk kolom lain** | Pakai salinan template baru. Pindahkan isi sel sesuai huruf kolom dan jangan menyisipkan kolom inti. Jika CSV jadi satu kolom, simpan ulang salinan sebagai XLSX. |
| **Bab kosong setelah impor** | Periksa judul **Bab** atau **Kategori** di baris 1 dan data pada baris yang sama dengan soal. |
| **File tidak bisa dibaca atau terlalu besar** | Buka file di Excel, simpan salinan baru sebagai XLSX, hapus baris kosong yang panjang, dan pecah paket sesuai batas unggahan. |
