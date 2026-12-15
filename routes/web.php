<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\HasilUjianController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\JurusanMatkulController;
use App\Http\Controllers\KartuController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KelasDosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatkulController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\PengawasanUjianController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\SoalEssayController;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\UjianEssayController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::get('/auth', [AuthController::class, 'index'])->name('auth.index');
Route::get('/auth/login', [AuthController::class, 'index'])->name('auth.login');
Route::post('/auth/cek_login', [AuthController::class, 'cekLogin'])->name('auth.cek_login');
Route::get('/auth/cek_akses', [AuthController::class, 'cekAkses'])->name('auth.cek_akses');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
Route::match(['get', 'post'], '/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::get('/auth/forgot_password', [AuthController::class, 'forgotPassword'])->name('auth.forgot_password');
Route::post('/auth/forgot_password', [AuthController::class, 'sendResetLink'])->name('auth.forgot_password.submit');
Route::get('/auth/reset_password/{code}', [AuthController::class, 'resetPasswordForm'])->name('auth.reset_password');
Route::post('/auth/reset_password/{code}', [AuthController::class, 'resetPasswordSubmit'])->name('auth.reset_password.submit');
Route::get('/auth/activate/{id}/{code?}', [AuthController::class, 'activate'])->name('auth.activate');

/*
|--------------------------------------------------------------------------
| Authenticated CBT Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/panduan/{bagian?}', PanduanController::class)->name('panduan');

    // Profile & Password (available to authenticated users; admin can edit any user)
    Route::get('/users/edit/{id}', [UsersController::class, 'edit'])->name('users.edit');
    Route::post('/users/change_password', [UsersController::class, 'changePassword'])->name('users.change_password');

    // Dropdown AJAX endpoints shared by Admin & SPP
    Route::middleware('role:admin,spp')->group(function () {
        Route::get('/jurusan/load_jurusan', [JurusanController::class, 'loadJurusan'])->name('jurusan.load');
        Route::get('/jurusan/jurusan_by_kelas/{kelas}', [JurusanController::class, 'jurusanByKelas'])->name('jurusan.by_kelas');
        Route::get('/kelas/kelas_by_jurusan/{id}', [KelasController::class, 'kelasByJurusan'])->name('kelas.by_jurusan');

        // Master Mahasiswa
        Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
            Route::get('/', [MahasiswaController::class, 'index'])->name('index');
            Route::post('/data', [MahasiswaController::class, 'data'])->name('data');
            Route::get('/add', [MahasiswaController::class, 'add'])->name('add');
            Route::get('/edit/{id}', [MahasiswaController::class, 'edit'])->name('edit');
            Route::post('/save', [MahasiswaController::class, 'save'])->name('save');
            Route::post('/delete', [MahasiswaController::class, 'delete'])->name('delete');
            Route::post('/create_user', [MahasiswaController::class, 'createUser'])->name('create_user');
            Route::post('/buat_semua_akun', [MahasiswaController::class, 'buatSemuaAkun'])->name('buat_semua_akun');
            Route::get('/import', [MahasiswaController::class, 'import'])->name('import');
            Route::post('/preview', [MahasiswaController::class, 'preview'])->name('preview');
            Route::post('/do_import', [MahasiswaController::class, 'doImport'])->name('do_import');
            Route::get('/naikkelas', [MahasiswaController::class, 'naikKelas'])->name('naikkelas');
        });
    });

    // SPP & Admin Student Status Management
    Route::middleware('role:spp,admin')->group(function () {
        Route::get('/users/listsiswa', [UsersController::class, 'listSiswa'])->name('users.listsiswa');
        Route::post('/users/datasiswa/{id?}', [UsersController::class, 'dataSiswa'])->name('users.datasiswa');
        Route::post('/users/ubahstatus', [UsersController::class, 'ubahStatus'])->name('users.ubahstatus');
    });

    // Administrator Only Routes
    Route::middleware('role:admin')->group(function () {
        // Users Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UsersController::class, 'index'])->name('index');
            Route::post('/data/{id?}', [UsersController::class, 'data'])->name('data');
            Route::post('/edit_info', [UsersController::class, 'editInfo'])->name('edit_info');
            Route::post('/edit_status', [UsersController::class, 'editStatus'])->name('edit_status');
            Route::post('/edit_level', [UsersController::class, 'editLevel'])->name('edit_level');
            Route::match(['post', 'delete'], '/delete/{id}', [UsersController::class, 'delete'])->name('delete');
        });

        // Kartu Peserta PDF
        Route::post('/kartu/kartupeserta', [KartuController::class, 'kartuPeserta'])->name('kartu.peserta');

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/truncate', [SettingsController::class, 'truncate'])->name('settings.truncate');

        // Master Program Keahlian (Jurusan)
        Route::prefix('jurusan')->name('jurusan.')->group(function () {
            Route::get('/', [JurusanController::class, 'index'])->name('index');
            Route::post('/data', [JurusanController::class, 'data'])->name('data');
            Route::match(['get', 'post'], '/add', [JurusanController::class, 'add'])->name('add');
            Route::post('/edit', [JurusanController::class, 'edit'])->name('edit');
            Route::post('/save', [JurusanController::class, 'save'])->name('save');
            Route::post('/delete', [JurusanController::class, 'delete'])->name('delete');
            Route::get('/import', [JurusanController::class, 'import'])->name('import');
            Route::post('/preview', [JurusanController::class, 'preview'])->name('preview');
            Route::post('/do_import', [JurusanController::class, 'doImport'])->name('do_import');
        });

        // Master Kelas
        Route::prefix('kelas')->name('kelas.')->group(function () {
            Route::get('/', [KelasController::class, 'index'])->name('index');
            Route::post('/data', [KelasController::class, 'data'])->name('data');
            Route::match(['get', 'post'], '/add', [KelasController::class, 'add'])->name('add');
            Route::post('/edit', [KelasController::class, 'edit'])->name('edit');
            Route::post('/save', [KelasController::class, 'save'])->name('save');
            Route::post('/delete', [KelasController::class, 'delete'])->name('delete');
            Route::get('/import', [KelasController::class, 'import'])->name('import');
            Route::post('/preview', [KelasController::class, 'preview'])->name('preview');
            Route::post('/do_import', [KelasController::class, 'doImport'])->name('do_import');
        });

        // Master Mata Pelajaran (Matkul)
        Route::prefix('matkul')->name('matkul.')->group(function () {
            Route::get('/', [MatkulController::class, 'index'])->name('index');
            Route::post('/data', [MatkulController::class, 'data'])->name('data');
            Route::match(['get', 'post'], '/add', [MatkulController::class, 'add'])->name('add');
            Route::post('/edit', [MatkulController::class, 'edit'])->name('edit');
            Route::post('/save', [MatkulController::class, 'save'])->name('save');
            Route::post('/delete', [MatkulController::class, 'delete'])->name('delete');
            Route::get('/import', [MatkulController::class, 'import'])->name('import');
            Route::post('/preview', [MatkulController::class, 'preview'])->name('preview');
            Route::post('/do_import', [MatkulController::class, 'doImport'])->name('do_import');
        });

        // Master Guru (Dosen)
        Route::prefix('dosen')->name('dosen.')->group(function () {
            Route::get('/', [DosenController::class, 'index'])->name('index');
            Route::post('/data', [DosenController::class, 'data'])->name('data');
            Route::get('/add', [DosenController::class, 'add'])->name('add');
            Route::get('/edit/{id}', [DosenController::class, 'edit'])->name('edit');
            Route::post('/save', [DosenController::class, 'save'])->name('save');
            Route::post('/delete', [DosenController::class, 'delete'])->name('delete');
            Route::post('/create_user', [DosenController::class, 'createUser'])->name('create_user');
            Route::get('/import', [DosenController::class, 'import'])->name('import');
            Route::post('/preview', [DosenController::class, 'preview'])->name('preview');
            Route::post('/do_import', [DosenController::class, 'doImport'])->name('do_import');
        });

        // Relasi Jurusan - Matkul
        Route::prefix('jurusanmatkul')->name('jurusanmatkul.')->group(function () {
            Route::get('/', [JurusanMatkulController::class, 'index'])->name('index');
            Route::post('/data', [JurusanMatkulController::class, 'data'])->name('data');
            Route::get('/getJurusanId/{id}', [JurusanMatkulController::class, 'getJurusanId'])->name('get_jurusan_id');
            Route::get('/add', [JurusanMatkulController::class, 'add'])->name('add');
            Route::get('/edit/{id}', [JurusanMatkulController::class, 'edit'])->name('edit');
            Route::post('/save', [JurusanMatkulController::class, 'save'])->name('save');
            Route::post('/delete', [JurusanMatkulController::class, 'delete'])->name('delete');
        });

        // Relasi Kelas - Dosen
        Route::prefix('kelasdosen')->name('kelasdosen.')->group(function () {
            Route::get('/', [KelasDosenController::class, 'index'])->name('index');
            Route::post('/data', [KelasDosenController::class, 'data'])->name('data');
            Route::get('/add', [KelasDosenController::class, 'add'])->name('add');
            Route::get('/edit/{id}', [KelasDosenController::class, 'edit'])->name('edit');
            Route::post('/save', [KelasDosenController::class, 'save'])->name('save');
            Route::post('/delete', [KelasDosenController::class, 'delete'])->name('delete');
        });
    });

    // Bank Soal & Soal Essay (Admin & Dosen)
    Route::middleware('role:admin,dosen')->group(function () {
        Route::prefix('soal')->name('soal.')->group(function () {
            Route::get('/', [SoalController::class, 'index'])->name('index');
            Route::post('/data/{id?}/{dosen?}', [SoalController::class, 'data'])->name('data');
            Route::post('/detailsoal/{id?}/{dosen?}', [SoalController::class, 'detailSoal'])->name('detailsoal_data');
            Route::get('/soaldetail/{id_soal}', [SoalController::class, 'soalDetail'])->name('soaldetail');
            Route::get('/detail/{id}', [SoalController::class, 'detail'])->name('detail');
            Route::get('/add', [SoalController::class, 'add'])->name('add');
            Route::get('/edit/{id}', [SoalController::class, 'edit'])->name('edit');
            Route::post('/save', [SoalController::class, 'save'])->name('save');
            Route::post('/delete', [SoalController::class, 'delete'])->name('delete');
            Route::get('/import', [SoalController::class, 'import'])->name('import');
            Route::post('/preview', [SoalController::class, 'preview'])->name('preview');
            Route::post('/do_import', [SoalController::class, 'doImport'])->name('do_import');
            Route::get('/uploadgambar', [SoalController::class, 'uploadGambar'])->name('uploadgambar');
            Route::post('/upload_image', [SoalController::class, 'uploadImage'])->name('upload_image');
        });

        Route::prefix('soalessay')->name('soalessay.')->group(function () {
            Route::get('/', [SoalEssayController::class, 'index'])->name('index');
            Route::post('/data/{id?}/{dosen?}', [SoalEssayController::class, 'data'])->name('data');
            Route::get('/detail/{id}', [SoalEssayController::class, 'detail'])->name('detail');
            Route::get('/add', [SoalEssayController::class, 'add'])->name('add');
            Route::get('/edit/{id}', [SoalEssayController::class, 'edit'])->name('edit');
            Route::post('/save', [SoalEssayController::class, 'save'])->name('save');
            Route::post('/delete', [SoalEssayController::class, 'delete'])->name('delete');
            Route::get('/import', [SoalEssayController::class, 'import'])->name('import');
            Route::post('/preview', [SoalEssayController::class, 'preview'])->name('preview');
            Route::post('/do_import', [SoalEssayController::class, 'doImport'])->name('do_import');
        });

        Route::post('/ujian/akumulasikan', [UjianController::class, 'akumulasikan'])->name('ujian.akumulasikan');

        Route::prefix('pengawasan')->name('pengawasan.')->group(function () {
            Route::get('/', [PengawasanUjianController::class, 'index'])->name('index');
            Route::get('/{jenis}/{id}', [PengawasanUjianController::class, 'detail'])->whereIn('jenis', ['pg', 'esai'])->whereNumber('id')->name('detail');
            Route::post('/{jenis}/{id}/peserta/{attempt}/kode', [PengawasanUjianController::class, 'terbitkan'])
                ->whereIn('jenis', ['pg', 'esai'])->whereNumber(['id', 'attempt'])->name('terbitkan');
        });

        // Hasil Ujian (Admin & Dosen)
        Route::prefix('hasilujian')->name('hasilujian.')->group(function () {
            Route::get('/', [HasilUjianController::class, 'index'])->name('index');
            Route::post('/data', [HasilUjianController::class, 'data'])->name('data');
            Route::get('/detail/{id}', [HasilUjianController::class, 'detail'])->name('detail');
            Route::post('/NilaiMhs/{id}', [HasilUjianController::class, 'nilaiMhs'])->name('nilai_mhs');
            Route::get('/cetak_detail/{id}', [HasilUjianController::class, 'cetakDetail'])->name('cetak_detail');
            Route::get('/cetakexcel/{id}', [HasilUjianController::class, 'cetakExcel'])->name('cetak_excel');
            Route::get('/analisis/{id}', [HasilUjianController::class, 'analisis'])->name('analisis');
            Route::get('/export/{id}', [HasilUjianController::class, 'export'])->name('export');
            Route::post('/resetujian', [HasilUjianController::class, 'resetUjian'])->name('reset');
            Route::get('/cektidakikut', [HasilUjianController::class, 'cekTidakIkut'])->name('tidak_ikut');
        });
    });

    // Cetak Hasil Ujian (Mahasiswa & Admin/Dosen)
    Route::get('/hasilujian/cetak/{id}', [HasilUjianController::class, 'cetak'])->name('hasilujian.cetak');

    // Manajemen Ujian & Ujian Essay (Dosen)
    Route::middleware('role:dosen')->group(function () {
        Route::prefix('ujian')->name('ujian.')->group(function () {
            Route::get('/master', [UjianController::class, 'master'])->name('master');
            Route::post('/json/{id?}', [UjianController::class, 'json'])->name('json');
            Route::get('/add', [UjianController::class, 'add'])->name('add');
            Route::get('/edit/{id}', [UjianController::class, 'edit'])->name('edit');
            Route::post('/save', [UjianController::class, 'save'])->name('save');
            Route::post('/delete', [UjianController::class, 'delete'])->name('delete');
            Route::post('/refresh_token/{id}', [UjianController::class, 'refreshToken'])->name('refresh_token');
        });

        Route::prefix('ujianessay')->name('ujianessay.')->group(function () {
            Route::get('/master', [UjianEssayController::class, 'master'])->name('master');
            Route::post('/json/{id?}', [UjianEssayController::class, 'json'])->name('json');
            Route::get('/add', [UjianEssayController::class, 'add'])->name('add');
            Route::get('/edit/{id}', [UjianEssayController::class, 'edit'])->name('edit');
            Route::post('/save', [UjianEssayController::class, 'save'])->name('save');
            Route::post('/delete', [UjianEssayController::class, 'delete'])->name('delete');
            Route::post('/refresh_token/{id}', [UjianEssayController::class, 'refreshToken'])->name('refresh_token');
        });
    });

    // Ujian & Ujian Essay (Mahasiswa)
    Route::middleware('role:mahasiswa')->group(function () {
        Route::prefix('sesi-ujian')->name('sesi_ujian.')->group(function () {
            Route::get('/{jenis}/{id}/pulihkan', [PengawasanUjianController::class, 'formulir'])
                ->whereIn('jenis', ['pg', 'esai'])->whereNumber('id')->name('pulihkan');
            Route::post('/{jenis}/{id}/pulihkan', [PengawasanUjianController::class, 'pulihkan'])
                ->whereIn('jenis', ['pg', 'esai'])->whereNumber('id')->middleware('throttle:8,1,pemulihan-ujian')->name('pakai_kode');
            Route::post('/{jenis}/aktivitas', [PengawasanUjianController::class, 'aktivitas'])
                ->whereIn('jenis', ['pg', 'esai'])->middleware('throttle:15,1,aktivitas-ujian')->name('aktivitas');
        });

        Route::prefix('ujian')->name('ujian.')->group(function () {
            Route::get('/list', [UjianController::class, 'list'])->name('list');
            Route::post('/list_json', [UjianController::class, 'listJson'])->name('list_json');
            Route::get('/token/{id}', [UjianController::class, 'token'])->name('token');
            Route::post('/cektoken', [UjianController::class, 'cekToken'])->name('cektoken');
            Route::get('/lanjutkanujian', [UjianController::class, 'lanjutkanUjian'])->name('lanjutkan');

            Route::middleware('exam.session')->group(function () {
                Route::get('/', [UjianController::class, 'index'])->name('sheet');
                Route::post('/simpan_satu', [UjianController::class, 'simpanSatu'])->name('simpan_satu');
                Route::post('/simpan_akhir', [UjianController::class, 'simpanAkhir'])->name('simpan_akhir');
            });
        });

        Route::prefix('ujianessay')->name('ujianessay.')->group(function () {
            Route::get('/list', [UjianEssayController::class, 'list'])->name('list');
            Route::post('/list_json', [UjianEssayController::class, 'listJson'])->name('list_json');
            Route::get('/token/{id}', [UjianEssayController::class, 'token'])->name('token');
            Route::post('/cektoken', [UjianEssayController::class, 'cektoken'])->name('cektoken');
            Route::get('/lanjutkanujian', [UjianEssayController::class, 'lanjutkanUjian'])->name('lanjutkan');
            Route::get('/', [UjianEssayController::class, 'index'])->name('sheet');
        });
    });
});
