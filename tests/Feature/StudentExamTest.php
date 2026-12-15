<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Group;
use App\Models\HasilUjian;
use App\Models\Mahasiswa;
use App\Models\Soal;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Tests\TestCase;

class StudentExamTest extends TestCase
{
    use RefreshDatabase;

    private Ujian $exam;

    private Mahasiswa $student;

    private HasilUjian $attempt;

    private string $key;

    /** @var list<int> */
    private array $questions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->withoutVite();
        $this->withCredentials();
        $this->withCookie(config('session.cookie'), Str::random(40));
        $this->student = Mahasiswa::firstOrFail();
        $this->actingAs(User::where('username', $this->student->nim)->firstOrFail());
        $teacher = Dosen::firstOrFail();

        $this->exam = Ujian::create([
            'nama_ujian' => 'Simulasi matematika',
            'dosen_id' => $teacher->id_dosen,
            'matkul_id' => $teacher->matkul_id,
            'jumlah_soal' => 2,
            'jenis' => 'urut',
            'waktu' => 60,
            'tgl_mulai' => now()->subMinutes(10),
            'terlambat' => now()->addHour(),
            'token' => 'ABCDE',
            'status_ujian' => '1',
        ]);

        $this->questions = [];
        foreach (['Pertanyaan pertama', 'Pertanyaan kedua'] as $text) {
            $this->questions[] = Soal::create([
                'dosen_id' => $teacher->id_dosen,
                'matkul_id' => $teacher->matkul_id,
                'soal' => $text,
                'opsi_a' => 'Ya',
                'opsi_b' => 'Tidak',
                'jawaban' => 'A',
                'bobot' => 50,
                'created_on' => time(),
                'updated_on' => time(),
            ])->id_soal;
        }
        [$first, $second] = $this->questions;
        $this->attempt = HasilUjian::create([
            'ujian_id' => $this->exam->id_ujian,
            'mahasiswa_id' => $this->student->id_mahasiswa,
            'list_soal' => "$first,$second",
            'list_jawaban' => "$first::N,$second::N",
            'tgl_mulai' => now()->subMinutes(5),
            'tgl_selesai' => now()->addMinutes(55),
            'status' => 'Y',
        ]);
        $this->key = Crypt::encryptString((string) $this->attempt->id);
    }

    public function test_student_schedule_renders_without_management_scripts_and_can_be_searched(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('pdfmake.min.js')
            ->assertDontSee('ckeditor.js')
            ->assertDontSee('jquery-3.3.1.min.js');

        $this->get(route('ujian.list', ['q' => 'matematika']))
            ->assertOk()
            ->assertSee('Simulasi matematika')
            ->assertSee('Lanjutkan ujian')
            ->assertDontSee('jquery.dataTables.min.js');

        $this->get(route('ujian.list', ['q' => 'fisika']))
            ->assertOk()
            ->assertSee('Tidak ada ujian yang cocok dengan pencarian.')
            ->assertDontSee('Simulasi matematika');
    }

    public function test_first_sheet_opens_directly_and_only_reopening_increments_the_counter(): void
    {
        $exam = $this->exam->replicate()->fill(['status_curang' => '1', 'jenis' => 'acak']);
        $exam->save();

        $token = $this->postJson(route('ujian.cektoken'), ['id_ujian' => $exam->id_ujian, 'token' => $exam->token])
            ->assertOk()->assertJsonPath('status', true);
        $sheet = route('ujian.sheet', ['key' => $token->json('key')]);

        $this->get($sheet)->assertOk()->assertSee('data-exam-question', false);
        $attempt = HasilUjian::where('ujian_id', $exam->id_ujian)->firstOrFail();
        $this->assertSame(0, (int) $attempt->jml_buka_ulang);
        $this->assertFalse(session()->has('exam_token_verified_'.$exam->id_ujian));

        $this->get($sheet)->assertOk();
        $this->assertSame(1, (int) $attempt->fresh()->jml_buka_ulang);
    }

    public function test_student_can_submit_pending_changes_in_one_request_and_late_saves_cannot_change_the_result(): void
    {
        [$first, $second] = $this->questions;

        $this->postJson(route('ujian.simpan_satu'), [
            'id' => $this->key,
            'perubahan' => [$first => ['jawaban' => 'A', 'ragu' => 'Y']],
        ])->assertOk()->assertJsonPath('status', true);

        $this->assertSame("$first:A:Y,$second::N", $this->attempt->fresh()->list_jawaban);

        $this->postJson(route('ujian.simpan_akhir'), [
            'id' => $this->key,
            'perubahan' => [$second => ['jawaban' => 'A', 'ragu' => 'N']],
        ])->assertOk()->assertJsonPath('status', true)->assertJsonPath('data.jml_benar', 2);

        $this->postJson(route('ujian.simpan_satu'), [
            'id' => $this->key,
            'perubahan' => [$first => ['jawaban' => 'B', 'ragu' => 'N']],
        ])->assertOk()->assertJsonPath('selesai', true);

        $this->postJson(route('ujian.simpan_akhir'), ['id' => $this->key])
            ->assertOk()->assertJsonPath('status', true);

        $this->assertSame("$first:A:Y,$second:A:N", $this->attempt->fresh()->list_jawaban);
        $this->assertSame(100.0, $this->attempt->fresh()->nilai);
        $this->assertSame([$first => 'A', $second => 'A'], $this->attempt->fresh()->kunci_penilaian);
    }

    public function test_old_form_submissions_are_still_accepted_and_only_assigned_questions_are_updated(): void
    {
        [$first, $second] = $this->questions;

        $this->postJson(route('ujian.simpan_satu'), [
            'id' => $this->key, 'jml_soal' => 2,
            'id_soal_1' => $first, 'opsi_1' => 'A', 'rg_1' => 'Y',
        ])->assertOk()->assertJsonPath('status', true);

        $this->postJson(route('ujian.simpan_satu'), [
            'id' => $this->key,
            'perubahan' => [999998 => ['jawaban' => 'A', 'ragu' => 'N']],
        ])->assertOk()->assertJsonPath('status', true);

        $this->assertSame("$first:A:Y,$second::N", $this->attempt->fresh()->list_jawaban);
    }

    public function test_expired_attempt_is_scored_using_answers_already_saved(): void
    {
        [$first, $second] = $this->questions;
        $this->attempt->update(['tgl_selesai' => now()->subMinute(), 'list_jawaban' => "$first:A:N,$second::N"]);

        $this->postJson(route('ujian.simpan_akhir'), [
            'id' => $this->key,
            'perubahan' => [$second => ['jawaban' => 'A', 'ragu' => 'N']],
        ])->assertOk()->assertJsonPath('selesai', true);

        $this->assertSame("$first:A:N,$second::N", $this->attempt->fresh()->list_jawaban);
        $this->assertSame(50.0, $this->attempt->fresh()->nilai);
    }

    public function test_student_cannot_update_another_students_attempt(): void
    {
        $other = User::factory()->create(['username' => '987654321', 'active' => 1]);
        $other->groups()->attach(Group::where('name', 'mahasiswa')->firstOrFail()->id);
        Mahasiswa::create([
            'nim' => $other->username,
            'nama' => $other->name,
            'email' => $other->email,
            'jenis_kelamin' => 'L',
            'kelas_id' => $this->student->kelas_id,
        ]);
        $this->actingAs($other);

        $this->postJson(route('ujian.simpan_akhir'), ['id' => $this->key])
            ->assertOk()->assertJsonPath('status', false);
        $this->assertSame('Y', $this->attempt->fresh()->status);
    }
}
