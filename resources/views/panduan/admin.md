# Panduan Admin

Panduan ini mengikuti urutan kerja sekolah, dari menyiapkan data awal sampai mengarsipkan nilai. Semua tangkapan layar memakai data latihan.

**Dalam panduan ini** · [Urutan penyiapan](#urutan-penyiapan) · [Data sekolah](#data-sekolah) · [Impor data](#impor-data) · [Akun dan akses](#akun-dan-akses) · [Kartu peserta](#kartu-peserta) · [Pengawasan dan hasil](#pengawasan-dan-hasil) · [Perawatan dan kendala](#perawatan-dan-kendala)

## Urutan penyiapan

1. Masuk dengan email akun admin sekolah. Gunakan **Dashboard** untuk memeriksa ringkasan dan menu.
2. Isi **Program keahlian** dan **Mata pelajaran**. Tambahkan **Kelas** dengan program yang benar, lalu tambahkan **Guru** dan **Siswa**.
3. Atur **Jurusan dan mapel** sesuai kebutuhan sekolah dan **Kelas dan guru** sesuai pembagian mengajar. Coba dengan satu kelas latihan sebelum memasukkan banyak peserta.
4. Buat akun guru dan siswa. Periksa email, status aktif, dan perannya sebelum membagikan akses.
5. Minta guru menyiapkan bank soal, membuat jadwal, dan mencoba satu ujian latihan. Simulasikan masuk, menyimpan, mengumpulkan, dan memulihkan sesi sebelum hari ujian.
6. Pada hari ujian, arahkan pengawas ke **Panel pengawas**. Setelah selesai, unduh ringkasan dan detail nilai yang dibutuhkan sekolah.

[![Dashboard admin dengan menu data sekolah, ujian, dan administrasi](../../../public/assets/panduan/admin-dashboard.jpg)](../../../public/assets/panduan/admin-dashboard.jpg)

## Data sekolah

| Menu | Isi dan langkah |
| --- | --- |
| **Program keahlian** | Tambahkan nama program, misalnya Teknik Komputer dan Jaringan. Pakai **Edit** jika penamaannya salah dan program yang sama sudah dipakai. |
| **Mata pelajaran** | Tambahkan nama mata pelajaran yang akan dipakai guru dan relasi program. Periksa ejaan supaya data yang sama tidak dibuat dua kali. |
| **Kelas** | Buat kelas dan pilih program keahliannya. Ikuti isian nama atau kode pada formulir. Gunakan **Lihat ID** pada halaman impor jika ID program dibutuhkan. |
| **Guru** | Isi NIP, nama, email guru, dan mata pelajaran. Gunakan data guru yang sama saat membuat akun dan menetapkan kelas. |
| **Siswa** | Isi NIS, nama, email, jenis kelamin, program keahlian, dan kelas. Formulir lama dapat menulis **NIM** untuk NIS. Pilih program sebelum memilih kelas. |
| **Jurusan dan mapel** | Buat pasangan program keahlian dengan mata pelajaran yang sesuai. Periksa daftar relasi sebelum menambah pasangan yang sama. |
| **Kelas dan guru** | Kaitkan guru dengan setiap kelas yang diajarnya. Relasi ini menentukan apakah ujian milik guru tersedia untuk sebuah kelas. |

### Tambah, ubah, pindah kelas, dan hapus

- Buka menu data → **Tambah** → isi formulir → simpan → periksa kembali daftar. Gunakan pencarian atau penyaring bila tersedia.
- Untuk perubahan satu data, buka tombol aksi **Edit** di baris yang tepat. Ketika siswa pindah kelas, ubah program dan kelasnya melalui data siswa. Cek dampaknya pada akses jadwal. Lakukan perubahan sebelum siswa memulai ujian.
- Jika tersedia hapus massal, centang hanya baris yang sudah diperiksa dan baca konfirmasinya. Program, kelas, guru, mata pelajaran, dan siswa dapat terkait dengan jadwal dan hasil. Simpan arsip yang diperlukan dan koordinasikan sebelum menghapus data yang pernah dipakai.
- Nama atau email pada data sekolah dan akun login dapat perlu dibetulkan di dua tempat. Cek daftar **Guru** atau **Siswa**, lalu cek daftar **Pengguna**. Jangan mengganti NIP/NIS atau email tanpa mengecek dampaknya pada hubungan akun dengan data sekolah.

[![Daftar relasi Kelas dan Guru untuk memeriksa pembagian mengajar](../../../public/assets/panduan/admin-kelas-guru.jpg)](../../../public/assets/panduan/admin-kelas-guru.jpg)

## Impor data

Impor cocok untuk menambah banyak baris. Siapkan data rujukan dahulu karena banyak template memakai **ID angka** dari BeAD CBT. NIP, NIS, dan nama kelas mempunyai fungsi berbeda dari ID.

| Template dari menu | Kolom yang perlu disiapkan |
| --- | --- |
| **Program keahlian** | Nama program keahlian. |
| **Mata pelajaran** | Nama mata pelajaran. |
| **Kelas** | Nama kelas dan ID program keahlian. Template dapat menulis **ID Jurusan**. |
| **Guru** | NIP, nama guru, email, dan ID mata pelajaran. |
| **Siswa** | NIS, nama, email, jenis kelamin, dan ID kelas. Tulis nilai jenis kelamin sesuai contoh template, seperti L atau P. |

1. Pada menu yang sesuai, buka **Impor → Unduh template**. Kerjakan pada salinan template. Pertahankan urutan kolom dan baris judul. Aplikasi membaca lembar pertama dan mulai dari baris kedua.
2. Masukkan satu data per baris. Formatkan kolom **NIS** dan **NIP** sebagai **Text/Teks** sebelum mengetik jika ada nol di depan. Bila Excel sudah membuang nol, memindahkan format ke Text saja tidak mengembalikannya. Ketik lagi nomor dari sumber yang benar.
3. Gunakan **Lihat ID**, jika tersedia, untuk mencocokkan angka dengan kelas, program, atau mata pelajaran. Hapus contoh bawaan dan baris yang datanya baru terisi sebagian.
4. Simpan salinan dalam **.xlsx**. Form impor master juga dapat menerima **.xls** atau **.csv**. Untuk file master, batas unggah aplikasi umumnya **2 MB**. Pecah menjadi beberapa file bila diperlukan dan pertahankan judul di tiap file.
5. Pilih file → **Pratinjau data**. Cocokkan beberapa baris pertama dan terakhir serta perhatikan pesan salah format. Perbaiki pada file Excel dan buat pratinjau baru.
6. Tekan tombol **Impor** yang muncul untuk menyimpan. Gunakan daftar utama untuk memeriksa hasil. Jangan mengunggah file yang sama berulang kali untuk memperbarui data. Untuk perbaikan kecil, gunakan **Edit** pada baris yang sudah ada.
7. Jika email atau ID ditolak, cek apakah data telah diimpor sebelumnya, ada ID yang salah, atau dua siswa memakai email yang sama. Pisahkan baris bermasalah agar mudah diperiksa.

[![Halaman Impor Data Siswa dengan tautan template dan tombol Pratinjau data](../../../public/assets/panduan/admin-impor-siswa.jpg)](../../../public/assets/panduan/admin-impor-siswa.jpg)

Untuk bank soal, gunakan tata letak khusus di [Excel dan Impor Soal](impor-soal.md). Pengisian file soal berbeda dari file data siswa.

## Akun dan akses

| Peran | Cakupan kerja |
| --- | --- |
| **Administrator** | Data sekolah, akun dan peran, kartu peserta, bank soal, panel pengawas, serta hasil seluruh ujian yang dapat diakses admin. |
| **Guru** | Bank soal dan jadwal ujian milik sendiri. Guru dapat mengawasi ujian sendiri dan melihat hasilnya. |
| **Siswa** | Jadwal yang tersedia untuk kelasnya, lembar ujian, dan profilnya sendiri. |
| **Petugas SPP** | Data siswa dan status akun siswa. [Buka panduan SPP](spp.md). |

### Buat dan periksa akun

1. Untuk siswa, buka **Data sekolah → Siswa**. Gunakan aksi **Buat Akun** pada baris siswa atau **Buat Akun Semua Siswa**. Pembuatan massal melewati siswa yang sudah mempunyai akun.
2. Untuk guru, buka **Data sekolah → Guru**, lalu gunakan aksi pembuatan akun pada baris guru.
3. Buka **Administrasi → Pengguna**. Cari dengan email atau nama. Periksa bahwa akun yang tepat berstatus **aktif** dan mempunyai peran yang sesuai.
4. Siswa masuk dengan email. Pada pembuatan akun siswa dari menu **Siswa**, NIS menjadi kata sandi awal. Bagikan kredensial secara pribadi dan minta siswa segera menggantinya. Konfirmasikan kredensial awal guru melalui prosedur sekolah.
5. Gunakan pengaturan **info**, **status**, atau **level** pada baris yang tepat sesuai kebutuhan. Gunakan penonaktifan bila tujuan hanya menghentikan akses. Hapus akun hanya untuk kasus yang sudah disetujui sekolah.

### Periksa kendala masuk

- Pastikan email akun sama dengan email yang diketik pengguna. Tautan lupa kata sandi mencatat permintaan. Bila pengguna tidak menerima langkah lanjutan, arahkan ke mekanisme reset yang dikelola sekolah.
- Jika pengguna terkunci karena percobaan berulang, minta berhenti mencoba dan tunggu beberapa menit.
- Profil pribadi dan perubahan kata sandi berada di **Profil saya**. Pengguna yang masih mengetahui kata sandi saat ini dapat mengubahnya dari sana.
- Ketika akun yang aktif bisa masuk tetapi jadwal kosong, periksa peran, NIS yang menghubungkan akun dengan data siswa, kelas siswa, relasi **Kelas dan guru**, dan status ujian.

## Kartu peserta

1. Buka **Administrasi → Pengguna**.
2. Pilih **Kelas**. Daftar pilihan menampilkan nama kelas dan program keahliannya.
3. Pilih **Cetak Kartu Peserta**. PDF dapat terbuka di tab baru. Simpan atau cetak dari penampil PDF. Bila tab baru diblokir, izinkan pop-up untuk situs sekolah lalu coba lagi.
4. Cek nama, kelas, dan email. Kartu memuat kredensial awal siswa berdasarkan data yang dibuat sekolah. Jika kata sandi sudah diganti, pengguna harus memakai kata sandi terbaru.
5. Serahkan kartu per siswa. Jangan unggah PDF satu kelas ke kanal umum.

[![Halaman Pengguna dengan pemilihan kelas, cetak kartu peserta, dan daftar akun](../../../public/assets/panduan/admin-pengguna.jpg)](../../../public/assets/panduan/admin-pengguna.jpg)

## Pengawasan dan hasil

Admin membuka **Ujian → Panel pengawas** dan memilih **Pantau** pada ujian yang dimaksud. Gunakan filter nama, NIS, kelas, atau status untuk menemukan peserta. Konfirmasi masalah pada perangkat sebelum menerbitkan kode pemulihan. Kode mengunci sesi lama dan waktu ujian tetap berjalan.

Admin dapat membuka bank soal guru, memilih **Lihat ID** pada formulir impor, dan memeriksa pemilik sebelum menambah soal. Pembuatan jadwal dikerjakan melalui akun guru yang mengampu ujian.

Buka **Ujian → Hasil ujian → detail ujian** untuk melihat hasil pilihan ganda. Gunakan **Ringkasan (XLSX/PDF)** untuk rekap, **Detail jawaban (CSV)** untuk jawaban per butir, dan **Analisis butir soal** untuk distribusi serta persentase benar. Lihat [panduan pengawas](guru.md#pantau-ujian-dan-pulihkan-sesi) dan [panduan ekspor](guru.md#unduh-dan-buka-nilai) untuk langkah lengkap.

## Perawatan dan kendala

### Sebelum dan sesudah ujian

- Sebelum ujian, verifikasi daftar peserta dan satu akun latihan per kelas. Cocokkan jumlah soal, waktu, program keahlian, dan login perangkat yang benar-benar akan dipakai.
- Setelah ujian, unduh hasil sesuai kebijakan sekolah dan simpan di penyimpanan yang dibatasi. Nama, NIS, jawaban, kunci, serta nilai adalah data yang perlu dijaga.
- Sampaikan kendala kepada tim teknis sekolah dengan nama ujian, waktu, kelas terdampak, dan pesan yang terlihat. Bedakan satu perangkat bermasalah dari satu kelas gagal masuk. Hindari membagikan kata sandi dan token di laporan.

### Pengaturan dan penghapusan data

**Administrasi → Pengaturan → Kosongkan Table** dipakai untuk mengosongkan data aplikasi dalam skala besar. Gunakan hanya ketika sekolah telah menyetujui pengosongan, ujian berhenti, dan tim teknis telah membuat serta memeriksa cadangan. Ekspor XLSX/PDF/CSV hanya laporan, sehingga tidak dapat memulihkan keseluruhan aplikasi.

Untuk satu siswa yang harus pindah perangkat, gunakan **kode pemulihan**. Aksi **reset ujian** di hasil menghapus percobaan serta jawaban siswa pada ujian itu. Konfirmasikan identitas, ujian, dan izin sekolah sebelum menekan reset.
