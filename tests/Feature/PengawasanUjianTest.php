<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Group;
use App\Models\HasilUjian;
use App\Models\HasilUjianEssay;
use App\Models\Mahasiswa;
use App\Models\Soal;
use App\Models\Ujian;
use App\Models\UjianEssay;
use App\Models\User;
use App\Services\PengawasanUjian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Tests\TestCase;

class PengawasanUjianTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private User $teacher;

    private Ujian $exam;

    private HasilUjian $attempt;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->withCredentials();
        $this->simulateNewBrowser();
        $this->seed();
        $siswa = Mahasiswa::firstOrFail();
        $dosen = Dosen::firstOrFail();
        $this->student = User::where('username', $siswa->nim)->firstOrFail();
        $this->teacher = User::where('username', $dosen->nip)->firstOrFail();
        $this->exam = Ujian::create([
            'dosen_id' => $dosen->id_dosen,
            'matkul_id' => $dosen->matkul_id,
            'nama_ujian' => 'Simulasi terawasi',
            'jumlah_soal' => 1, 'waktu' => 45, 'jenis' => 'urut',
            'tgl_mulai' => now()->subMinutes(5), 'terlambat' => now()->addHour(),
            'token' => 'ABCDE', 'status_ujian' => '1', 'status_curang' => '1',
        ]);
        $soal = Soal::create([
            'dosen_id' => $dosen->id_dosen, 'matkul_id' => $dosen->matkul_id,
            'soal' => 'Pertanyaan', 'opsi_a' => 'Ya', 'opsi_b' => 'Tidak', 'jawaban' => 'A', 'bobot' => 100,
            'created_on' => time(), 'updated_on' => time(),
        ])->id_soal;
        $this->attempt = HasilUjian::create([
            'ujian_id' => $this->exam->id_ujian, 'mahasiswa_id' => $siswa->id_mahasiswa,
            'list_soal' => (string) $soal, 'list_jawaban' => "$soal:A:N",
            'tgl_mulai' => now()->subMinutes(4), 'tgl_selesai' => now()->addMinutes(41), 'status' => 'Y',
        ]);
    }

    public function test_panel_shows_roster_activity_and_blocks_other_roles_and_teachers(): void
    {
        $student = Mahasiswa::where('nim', $this->student->username)->firstOrFail();
        Mahasiswa::create([
            'nim' => '09999', 'nama' => 'Peserta Belum Masuk', 'email' => 'belum@example.test',
            'jenis_kelamin' => 'L', 'kelas_id' => $student->kelas_id,
        ]);
        $this->attempt->forceFill(['aktivitas_terakhir' => now()->subMinutes(3), 'simpan_terakhir' => now()->subMinutes(3)])->save();

        $detail = route('pengawasan.detail', ['pg', $this->exam->id_ujian]);
        $this->actingAs($this->teacher)->get(route('pengawasan.index'))
            ->assertOk()->assertSee('Simulasi terawasi');
        $this->get($detail)->assertOk()->assertSee('Peserta Belum Masuk')->assertSee('Simpan terakhir');
        $this->get($detail.'?status=terputus', ['X-Pengawasan' => 'roster'])
            ->assertOk()->assertSee($student->nama)->assertDontSee('Peserta Belum Masuk')->assertDontSee('<html', false);

        $this->actingAs($this->student)->get($detail)->assertForbidden();

        $dosenLain = User::factory()->create(['username' => Dosen::where('nip', '!=', $this->teacher->username)->firstOrFail()->nip, 'active' => 1]);
        $dosenLain->groups()->attach(Group::where('name', 'dosen')->firstOrFail()->id);
        $this->actingAs($dosenLain)->get($detail)->assertForbidden();
        $this->post($this->issueUrl(), ['alasan' => 'Perangkat rusak'])->assertForbidden();
    }

    public function test_recovery_requires_approval_and_revokes_old_sheet_without_erasing_answers(): void
    {
        $id = Crypt::encryptString((string) $this->attempt->id);
        $question = (int) $this->attempt->list_soal;
        $sheet = route('ujian.sheet', ['key' => Crypt::encryptString((string) $this->exam->id_ujian)]);
        $recover = route('sesi_ujian.pulihkan', ['pg', $this->attempt->id]);
        $use = route('sesi_ujian.pakai_kode', ['pg', $this->attempt->id]);

        $this->actingAs($this->student)->get($sheet)->assertOk();
        $this->assertNotNull($this->attempt->fresh()->sesi_ujian);
        $draft = ['id' => $id, 'perubahan' => [$question => ['jawaban' => 'B', 'ragu' => 'N']]];
        $this->simulateNewBrowser();
        $this->get($sheet)->assertRedirect($recover);
        $this->get($recover)->assertOk()->assertSee('Kode pemulihan');
        $this->postJson(route('ujian.simpan_satu'), $draft)->assertConflict();

        $this->actingAs($this->teacher)->from(route('pengawasan.detail', ['pg', $this->exam->id_ujian]))
            ->post($this->issueUrl(), ['alasan' => 'Layar perangkat rusak'])->assertRedirect()->assertSessionHas('kode_ujian');
        $code = session('kode_ujian');
        $this->assertNotSame($code, $this->attempt->fresh()->kode_pemulihan);

        $this->actingAs($this->student)->post($use, ['kode' => '00000000'])->assertSessionHasErrors('kode');
        $this->post($use, ['kode' => $code])->assertRedirect(route('ujian.lanjutkan', ['key' => $this->exam->id_ujian]));
        $this->assertSame("$question:A:N", $this->attempt->fresh()->list_jawaban);
        $this->assertEquals($this->attempt->tgl_selesai, $this->attempt->fresh()->tgl_selesai);
        $this->assertDatabaseHas('pemulihan_ujian', ['hasil_ujian_id' => $this->attempt->id, 'alasan' => 'Layar perangkat rusak', 'pengawas_id' => $this->teacher->id]);
        $this->assertDatabaseMissing('pemulihan_ujian', ['hasil_ujian_id' => $this->attempt->id, 'dipakai_pada' => null]);
        $this->post($use, ['kode' => $code])->assertSessionHasErrors('kode');
        $this->postJson(route('ujian.simpan_akhir'), $draft)->assertConflict();

        $this->get($sheet)->assertOk()->assertSee('data-answer="A"', false);
        $draft['tanda'] = app(PengawasanUjian::class)->tandaLembar('pg', $this->attempt->fresh());
        $this->postJson(route('ujian.simpan_satu'), $draft)->assertOk()->assertJsonPath('status', true);
        $this->assertSame("$question:B:N", $this->attempt->fresh()->list_jawaban);

        $this->simulateNewBrowser();
        $this->postJson(route('ujian.simpan_akhir'), $draft)->assertConflict();
        $this->assertSame('Y', $this->attempt->fresh()->status);
    }

    public function test_expired_code_is_rejected_and_completed_attempt_cannot_receive_new_code(): void
    {
        $this->actingAs($this->teacher)->post($this->issueUrl(), ['alasan' => 'Perangkat rusak'])
            ->assertSessionHas('kode_ujian');
        $code = session('kode_ujian');
        $this->attempt->forceFill(['pemulihan_kedaluwarsa' => now()->subMinute()])->save();
        $this->actingAs($this->student)->post(route('sesi_ujian.pakai_kode', ['pg', $this->attempt->id]), ['kode' => $code])
            ->assertSessionHasErrors('kode');
        $this->attempt->update(['status' => 'N']);
        $this->actingAs($this->teacher)->post($this->issueUrl(), ['alasan' => 'Perangkat rusak'])
            ->assertSessionHas('error');
    }

    public function test_visibility_signal_is_deduplicated_and_does_not_close_or_score_exam(): void
    {
        $sheet = route('ujian.sheet', ['key' => Crypt::encryptString((string) $this->exam->id_ujian)]);
        $signal = ['id' => Crypt::encryptString((string) $this->attempt->id), 'keluar_tampilan' => true];
        $this->actingAs($this->student)->get($sheet)->assertOk();
        $this->postJson(route('sesi_ujian.aktivitas', 'pg'), $signal)->assertOk();
        $this->postJson(route('sesi_ujian.aktivitas', 'pg'), $signal)->assertOk();

        $this->assertDatabaseHas('h_ujian', ['id' => $this->attempt->id, 'jumlah_keluar_tampilan' => 1, 'status' => 'Y']);
        $this->assertNotNull($this->attempt->fresh()->aktivitas_terakhir);
        $this->assertNull($this->attempt->fresh()->simpan_terakhir);
        $this->exam->update(['status_curang' => '0']);
        $this->attempt->forceFill(['terakhir_keluar_tampilan' => now()->subMinute()])->save();
        $this->postJson(route('sesi_ujian.aktivitas', 'pg'), $signal)->assertOk();
        $this->assertSame(1, (int) $this->attempt->fresh()->jumlah_keluar_tampilan);
    }

    public function test_essay_reader_has_the_same_session_recovery(): void
    {
        $essay = UjianEssay::create([
            'dosen_id' => $this->exam->dosen_id, 'matkul_id' => $this->exam->matkul_id,
            'nama_ujian_essay' => 'Ujian esai', 'jumlah_soal_essay' => 1, 'waktu_essay' => 60,
            'jenis_essay' => 'urut', 'tgl_mulai_essay' => now()->subMinute(),
            'tgl_akhir_essay' => now()->addHour(), 'token_essay' => 'ABCDE',
        ]);
        $attempt = HasilUjianEssay::create([
            'ujian_id_essay' => $essay->id_ujian_essay, 'mahasiswa_id' => $this->attempt->mahasiswa_id,
            'list_soal_essay' => '', 'tgl_mulai' => now()->subMinute(), 'tgl_selesai' => now()->addHour(), 'status' => 'Y',
        ]);
        $sheet = route('ujianessay.sheet', ['key' => Crypt::encryptString((string) $essay->id_ujian_essay)]);
        $this->actingAs($this->student)->get($sheet)->assertOk();
        $this->simulateNewBrowser();
        $this->get($sheet)->assertRedirect(route('sesi_ujian.pulihkan', ['esai', $attempt->id]));
        $this->actingAs($this->teacher)->get(route('pengawasan.detail', ['esai', $essay->id_ujian_essay]))
            ->assertOk()->assertSee('sesi baca lembar soal');
        $this->post(route('pengawasan.terbitkan', ['esai', $essay->id_ujian_essay, $attempt->id]), ['alasan' => 'Baterai habis'])
            ->assertSessionHas('kode_ujian');
        $code = session('kode_ujian');
        $this->actingAs($this->student)->post(route('sesi_ujian.pakai_kode', ['esai', $attempt->id]), ['kode' => $code])
            ->assertRedirect(route('ujianessay.lanjutkan', ['key' => $essay->id_ujian_essay]));
        $this->get($sheet)->assertOk();
    }

    private function issueUrl(): string
    {
        return route('pengawasan.terbitkan', ['pg', $this->exam->id_ujian, $this->attempt->id]);
    }

    private function simulateNewBrowser(): void
    {
        $this->withCookie(config('session.cookie'), Str::random(40));
    }
}
