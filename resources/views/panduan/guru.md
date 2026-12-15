# Panduan Guru dan Pengawas

Alur utama guru adalah menyiapkan bank soal, membuat jadwal, memantau peserta, lalu memeriksa dan mengunduh nilai. Gunakan akun guru sendiri agar soal dan ujian masuk ke mata pelajaran serta kelas yang sesuai.

**Dalam panduan ini** · [Periksa kesiapan](#periksa-kesiapan) · [Siapkan bank soal](#siapkan-bank-soal) · [Buat dan buka ujian](#buat-dan-buka-ujian) · [Pantau dan pulihkan sesi](#pantau-ujian-dan-pulihkan-sesi) · [Baca hasil dan analisis](#baca-hasil-dan-analisis) · [Unduh nilai](#unduh-dan-buka-nilai) · [Tangani kendala](#tangani-kendala)

## Periksa kesiapan

- Masuk dengan email guru terdaftar. Periksa nama serta mata pelajaran di formulir ujian. Bila salah atau kosong, minta admin memeriksa data guru dan mata pelajaran.
- Minta admin memastikan hubungan **Kelas dan guru** sudah benar. Ujian terlihat oleh siswa pada kelas yang terhubung dengan guru pembuat ujian.
- Siapkan soal yang cukup, kunci, bobot, dan pembagian bab. Uji satu sesi dengan akun latihan sebelum menerbitkan token kepada siswa.
- Tentukan cara pengumpulan esai dan sampaikan sebelum ujian. Tampilan esai berfungsi sebagai lembar soal dengan penghitung waktu.

## Siapkan bank soal

### Buat pilihan ganda melalui formulir

1. Dari menu **Ujian**, buka **Bank soal pilihan ganda → Buat Soal**.
2. Periksa guru dan mata pelajaran. Isi **Bab/Kategori** jika memakai pengelompokan. Pakai nama bab yang konsisten. Soal tanpa bab ikut dihitung sebagai kelompok tersendiri saat pengacakan.
3. Tulis pertanyaan dan pilihan yang digunakan. Gunakan editor untuk daftar, paragraf, tebal, dan simbol yang ditampilkan. Untuk gambar, audio, atau video, unggah file pada pertanyaan atau opsi yang sesuai.
4. Pilih **Kunci jawaban** A–E. Isi **Bobot** sesuai skema penilaian. Simpan, lalu buka detail untuk memeriksa teks, media, kunci, dan opsi.
5. Pakai pencarian, filter, atau detail bank untuk memeriksa soal. Untuk perbaikan, pilih **Edit** pada soal. Hapus hanya soal yang dipastikan tidak diperlukan dalam ujian yang masih berjalan atau arsip hasil.

[![Formulir pembuatan soal pilihan ganda dengan editor dan bagian opsi](../../../public/assets/panduan/guru-buat-soal.jpg)](../../../public/assets/panduan/guru-buat-soal.jpg)

### Buat esai atau impor dalam jumlah banyak

- Buka **Bank soal esai → Buat Soal**. Tulis perintah esai, isi bab bila diperlukan, dan tambahkan lampiran lewat formulir. Periksa apakah instruksi menjelaskan apa yang harus ditulis, panjang jawaban yang diharapkan, dan cara mengumpulkannya.
- Pada bank soal pilihan ganda, menu **Gambar** menyediakan unggahan untuk media yang akan dirujuk pada soal. Untuk paket banyak soal bermedia, gunakan ZIP yang berisi satu spreadsheet dan file media.
- Untuk banyak soal, gunakan **Impor** pada bank soal yang tepat. Panduan [Excel dan Impor Soal](impor-soal.md) memuat file latihan, posisi kolom, cara menambahkan baris baru dalam satu sel, dan solusi pesan pratinjau.

### Atur bobot dan bab dengan sengaja

Aplikasi menjumlahkan jawaban benar dan mengalikan jumlah itu dengan **rata-rata bobot soal dalam paket peserta**. Nilai dibulatkan ke bawah. Sebagai contoh, 7 jawaban benar dari paket 10 soal dengan bobot 10 pada tiap soal menghasilkan nilai 70. Gunakan bobot seragam bila sekolah menginginkan skor tetap per jawaban benar. Jika bobot bervariasi dan paket diacak, periksa hasil latihan karena rata-rata bisa berbeda antar paket.

Dalam mode **Acak**, pemilihan sebagian soal mempertahankan kuota bab yang proporsional terhadap isi bank. Misalnya, bila 40 dari 60 soal berasal dari Bab 1 dan 20 dari Bab 2, sebuah paket 15 soal berisi sekitar 10 soal dari Bab 1 dan 5 dari Bab 2. Soal yang dipilih dan urutannya bisa berbeda antar siswa. Jika semua soal diambil, aplikasi mengacak urutannya.

## Buat dan buka ujian

1. Pilih **Ujian pilihan ganda → Ujian Baru** atau masuk ke **Ujian esai** lalu gunakan tombol membuat ujian.
2. Isi **Nama Ujian** dengan huruf, angka, dan spasi, maksimal 50 karakter. Pilih jumlah soal sesuai bank guru dan mata pelajaran yang dipakai.
3. Tentukan **Tanggal Mulai**, **Tanggal Selesai**, dan **Waktu**. Pada pilihan ganda, tanggal selesai pada formulir menjadi batas mulai bagi siswa yang belum masuk. **Waktu** adalah durasi pengerjaan per peserta sejak sesi dibuat. Atur batas mulai dan durasi bersama-sama agar waktu selesai sesuai jadwal sekolah.
4. Pilih urutan soal. **Acak** memilih soal dari bank dan mengacak urutan. Pada mode **urut**, sistem memakai urutan soal dari bank sampai jumlahnya terpenuhi.
5. Untuk pilihan ganda, pilih **Soal Essay** bila ujian juga menampilkan bagian esai. Soal esai pada bagian tersebut diambil dari bank esai guru dan mata pelajaran yang sama. Siapkan pengumpulan esai terpisah. Aktifkan **Fitur Anti Curang** jika pengawas akan memakai sinyal keluar tampilan dan penghitung buka ulang. Pastikan **Status Ujian** aktif saat ujian harus muncul untuk siswa.
6. Simpan, lalu kembali ke daftar. Catat token pada baris ujian dan bagikan hanya kepada peserta yang berhak pada waktunya. Jika perlu, gunakan tombol pembaruan/putar ulang token. Token baru dipakai peserta untuk memulai, sedangkan siswa yang sudah memiliki sesi mengikuti jalur **Lanjutkan ujian**.
7. Uji melalui akun siswa latihan. Cocokkan mata pelajaran, jumlah soal, waktu, media, akses kelas, dan cara pengumpulan.

[![Formulir Ujian Baru dengan pengaturan jumlah soal, waktu, acak, esai, dan status](../../../public/assets/panduan/guru-buat-ujian.jpg)](../../../public/assets/panduan/guru-buat-ujian.jpg)

Periksa perubahan jadwal, kunci, dan isi bank sebelum siswa mulai. Selama ujian berlangsung, hindari menghapus soal atau mengubah kunci. Paket peserta yang sudah mulai menyimpan daftar ID soalnya, tetapi tampilan dan penilaian dapat dipengaruhi oleh perubahan pada bank sebelum penilaian dilakukan.

## Pantau ujian dan pulihkan sesi

1. Buka **Panel pengawas**. Cari ujian dan pilih **Pantau**. Panel tersedia untuk pilihan ganda dan esai.
2. Gunakan filter nama, NIS, kelas, atau status. Lihat **Aktivitas terakhir**, **Simpan terakhir** untuk pilihan ganda, dan **Keluar tampilan**. Data diperbarui setiap sekitar 25 detik pada halaman yang terlihat saat tidak sedang mengisi tindakan. Gunakan **Muat ulang** jika perlu.
3. Cocokkan baris peserta dengan kondisi yang dilaporkannya. Periksa kontak langsung sebelum memutuskan tindakan.

| Status atau kolom | Cara membacanya |
| --- | --- |
| **Belum masuk** | Belum ada percobaan untuk peserta. Periksa jadwal, token dan kelas jika siswa mengaku sudah menekan mulai. |
| **Mengerjakan** | Ada sesi aktif dengan aktivitas yang baru terpantau. |
| **Perlu dicek** | Aktivitas belum terlihat sekitar 2,5 menit. Periksa koneksi, perangkat, atau keberadaan siswa. Catatan simpan dan aktivitas memiliki arti yang berbeda. |
| **Menunggu kode** | Sesi lama dibekukan dan kode pemulihan sedang menunggu dipakai. Panel menampilkan bila kode sudah kedaluwarsa. |
| **Selesai / Sudah mengumpulkan / Waktu habis** | Periksa penandanya. **Sudah mengumpulkan** menampilkan waktu pengumpulan manual yang tercatat. **Waktu habis** menunjukkan sesi melewati waktunya. |
| **Keluar tampilan** | Sinyal dari browser yang bisa muncul saat siswa berpindah tab, membuka aplikasi lain, atau mengunci layar. Tinjau pola kejadian dan penjelasan siswa. Pemantauan tidak melihat isi tab lain dan sinyal ini tidak otomatis mengurangi nilai. |

[![Panel pengawas dengan status peserta, aktivitas, simpan terakhir, dan sinyal layar](../../../public/assets/panduan/guru-panel-pengawas.jpg)](../../../public/assets/panduan/guru-panel-pengawas.jpg)

### Saat HP atau komputer peserta bermasalah

1. Bila internet terputus tetapi tab lama masih bisa dipakai, minta siswa membiarkan tab terbuka, menyambung ulang, dan menunggu **Jawaban tersimpan**. Perpindahan perangkat diperlukan ketika siswa tidak bisa melanjutkan dari sesi tersebut.
2. Verifikasi identitas dan masalah siswa sesuai prosedur sekolah. Temukan **baris siswa yang tepat** di panel.
3. Buka **Izinkan pindah perangkat**, isi alasan singkat yang dapat dipahami pengawas lain, lalu pilih **Terbitkan kode**. Penerbitan langsung mengunci sesi lama. Jika kode lama kedaluwarsa dan waktu masih ada, kode baru menggantikannya.
4. Sampaikan kode kepada siswa secara pribadi. Pada perangkat baru, siswa masuk dengan akun yang sama → **Lanjutkan ujian** → masukkan kode. Kode berlaku lima menit dan hanya sekali pakai.
5. Pastikan siswa bisa melihat jawaban yang sudah tersimpan di server. Waktu ujian tetap berjalan dan jawaban yang belum sempat terkirim dari tab lama tidak ikut pindah. Lihat **Riwayat** untuk memeriksa alasan, pengawas, dan waktu penggunaan kode.

[![Tindakan Izinkan pindah perangkat dan kolom Alasan pemulihan di baris peserta](../../../public/assets/panduan/guru-izin-pemulihan.jpg)](../../../public/assets/panduan/guru-izin-pemulihan.jpg)

Jika melihat tanda keluar tampilan berulang, catat sesi, waktu, dan keterangan siswa. Pertimbangkan kondisi jaringan dan perangkat sebelum mengambil keputusan sesuai tata tertib. Kode pemulihan adalah tindakan bantuan yang memerlukan persetujuan pengawas.

## Baca hasil dan analisis

1. Buka **Hasil ujian**, cari ujian yang Anda miliki, lalu buka detail. Daftar hasil pilihan ganda muncul setelah ada percobaan. Jika belum ada peserta masuk, gunakan Panel Pengawas untuk melihat daftar.
2. Periksa jumlah benar, nilai, waktu mulai, dan status peserta. Tautan jumlah siswa **Tidak Ikut** membuka daftar peserta yang tidak tercatat mengikuti ujian. Gunakan **Muat ulang** bila data sedang berubah.
3. Bedakan hasil selesai dari pengerjaan yang masih aktif. Jika terlihat aksi untuk mengakumulasikan hasil yang waktunya sudah habis, periksa bahwa siswa sudah melewati batas waktu. Penilaian memakai jawaban yang sampai ke server.
4. Hindari **reset ujian** sebagai jalan pintas untuk perpindahan perangkat. Reset menghapus percobaan beserta jawabannya. Gunakan hanya apabila sekolah memang menyetujui pengerjaan baru dan jadwal masih mengizinkan.

### Baca Analisis Butir Soal

Klik **Analisis butir soal** di detail hasil. Gunakan **ID soal** untuk menemukan butir yang sama walaupun nomor tampilnya berbeda pada setiap siswa. Tabel hanya memakai peserta yang sudah selesai dan menerima butir itu.

- **Peserta** menunjukkan berapa peserta selesai yang menerima soal.
- **Benar** menunjukkan persentase dan jumlah jawaban benar di antara peserta yang menerima soal dan mempunyai kunci yang tersedia. Jawaban kosong ikut menjadi bagian jumlah tersebut bila soal mempunyai kunci.
- **A–E** menunjukkan berapa peserta memilih masing-masing pilihan. **Kosong** menunjukkan soal yang tidak dijawab.
- Jika seluruh peserta memilih opsi yang salah, periksa apakah soalnya ambigu, materi belum dipahami, atau kuncinya keliru. Jika sebuah opsi selalu nol, cek apakah pengecohnya terlalu mudah dikenali. Gunakan jumlah peserta untuk menilai seberapa jauh angka bisa digeneralisasi.
- Hasil baru memakai kunci ketika dinilai. Untuk hasil lama tanpa salinan kunci saat penilaian, aplikasi memakai kunci dari bank soal yang tersedia sekarang. Bila kunci sudah diubah, bandingkan dengan arsip sebelum menyimpulkan nilai historis keliru.

[![Analisis butir pilihan ganda yang menampilkan peserta, persen benar, distribusi A sampai E, dan jawaban kosong](../../../public/assets/panduan/guru-analisis-butir.jpg)](../../../public/assets/panduan/guru-analisis-butir.jpg)

## Unduh dan buka nilai

Di detail **Hasil ujian**, pilih salah satu mode berikut.

| Tombol | Isi dan kegunaan |
| --- | --- |
| **Ringkasan (PDF)** | Laporan siap dibaca atau dicetak, dengan informasi ujian, statistik ringkas, dan daftar nilai. Jika terbuka di tab baru, simpan atau cetak dari penampil PDF. |
| **Ringkasan (XLSX)** | Satu baris per peserta yang mempunyai percobaan, dengan NIS, nama, kelas, jurusan, jumlah benar, dan nilai. Cocok untuk rekap dan pengurutan. |
| **Detail jawaban (CSV)** | Satu baris per peserta selesai per soal yang dikerjakan. Isinya NIS, nama, kelas, nilai, posisi soal, ID dan teks soal, pilihan siswa, kunci, status jawaban, dan sumber kunci. |

[![Halaman detail hasil dengan tombol Ringkasan PDF, Ringkasan XLSX, Detail jawaban CSV, dan Analisis butir soal](../../../public/assets/panduan/guru-hasil-ekspor.jpg)](../../../public/assets/panduan/guru-hasil-ekspor.jpg)

### Buka CSV dengan kolom yang benar

1. Buka Excel, buat buku kerja kosong, lalu pilih **Data → Dari Teks/CSV**. Pilih file yang diunduh dari aplikasi.
2. Pada pratinjau, pilih pemisah **Koma/Comma**. Bila teks tidak terbaca dengan benar, pilih **UTF-8** pada asal/pengodean file.
3. Jika NIS memiliki nol di depan, pilih **Transform Data** dan atur kolom NIS sebagai **Text** sebelum memuat. Jika Excel menambah langkah otomatis **Changed Type**, hapus langkah itu lalu atur NIS sebagai Text agar nolnya tetap ada.
4. Pilih **Load/Muat**. Simpan sebagai **.xlsx** bila ingin menambah filter dan format. Arsipkan CSV asli agar catatannya tetap bisa diperiksa.
5. Untuk menelusuri jawaban seorang siswa, aktifkan **Data → Filter**, lalu pilih NIS pada judul kolom. Untuk membandingkan jawaban satu pertanyaan, filter **ID soal**. Gunakan **Posisi soal** hanya untuk melihat urutan peserta tersebut.

Untuk membuat tabel distribusi di Excel, pilih tabel CSV yang sudah dimuat, lalu pilih **Sisipkan → PivotTable → Lembar baru**. Seret **ID soal** ke **Rows/Baris**, **Jawaban siswa** ke **Columns/Kolom**, dan **NIS** ke **Values/Nilai**. Di pengaturan bidang nilai, pilih **Count/Hitung**. Kolom kosong pada distribusi menunjukkan jawaban yang belum diisi. Bandingkan jumlah per butir dengan halaman **Analisis butir soal**.

Petunjuk pemisah dan NIS dari Microsoft. [Impor file CSV di Excel](https://support.microsoft.com/en-us/excel/get-started/import-or-export-text-txt-or-csv-files) · [Pertahankan nol di depan](https://support.microsoft.com/en-us/excel/keeping-leading-zeros-and-large-numbers)

Beri akses file hanya kepada petugas yang berhak. Detail jawaban menyertakan jawaban dan kunci. Laporan per butir ini berlaku untuk pilihan ganda. Simpan penilaian esai sesuai cara pengumpulan sekolah.

## Tangani kendala

| Kendala | Periksa dan lakukan |
| --- | --- |
| Siswa tidak melihat ujian | Periksa waktu, status ujian pilihan ganda, filter daftar, kelas siswa, dan relasi guru dengan kelas. |
| Jumlah soal ditolak | Pastikan jumlah soal yang diminta tersedia di bank soal guru untuk jenis ujian dan mata pelajaran tersebut. |
| Token ditolak | Cocokkan ujian, jenis ujian, batas waktu mulai, dan token terbaru pada daftar. |
| Gambar tidak tampil | Cocokkan nama dan ekstensi file. Periksa file pada pratinjau dan buka soal melalui akun latihan. Untuk ZIP, gunakan nama unik dan masukkan file media yang dirujuk. |
| Ada peserta tanpa jawaban terakhir | Cek simpan terakhir dan status pengumpulan. Jika waktu sudah habis, komunikasi dengan sekolah memakai catatan yang sudah diterima server. |
| Analisis kosong | Periksa apakah sudah ada percobaan pilihan ganda yang selesai. Lembar esai tidak menghasilkan jawaban digital di modul ini. |
| PDF tidak terbuka atau CSV jadi satu kolom | Izinkan tab baru untuk situs sekolah pada ekspor PDF. Untuk CSV, gunakan **Data → Dari Teks/CSV** dan pilih koma. |
