<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\HasilUjian;
use App\Models\Mahasiswa;
use App\Models\Soal;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalisisButirUjianTest extends TestCase
{
    use RefreshDatabase;

    private Ujian $exam;

    private User $teacher;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->withoutVite();
        $teacher = Dosen::firstOrFail();
        $this->teacher = User::where('username', $teacher->nip)->firstOrFail();
        $siswa = Mahasiswa::firstOrFail();
        $this->student = User::where('username', $siswa->nim)->firstOrFail();
        $other = Mahasiswa::create([
            'nim' => '0234567', 'nama' => '=Nama contoh', 'email' => 'contoh@example.test',
            'jenis_kelamin' => 'L', 'kelas_id' => $siswa->kelas_id,
        ]);
        $active = Mahasiswa::create([
            'nim' => '0345678', 'nama' => 'Belum kumpul', 'email' => 'aktif@example.test',
            'jenis_kelamin' => 'L', 'kelas_id' => $siswa->kelas_id,
        ]);
        $this->exam = Ujian::create([
            'dosen_id' => $teacher->id_dosen, 'matkul_id' => $teacher->matkul_id, 'nama_ujian' => 'Ujian distribusi',
            'jumlah_soal' => 2, 'waktu' => 45, 'jenis' => 'acak',
            'tgl_mulai' => now()->subMinutes(10), 'terlambat' => now()->addHour(), 'token' => 'ABCDE',
        ]);
        [$first, $second] = collect(['Satu', 'Dua'])->map(fn (string $name) => Soal::create([
            'dosen_id' => $teacher->id_dosen, 'matkul_id' => $teacher->matkul_id,
            'soal' => '<p>Pertanyaan '.$name.'</p>', 'opsi_a' => 'Ya', 'opsi_b' => 'Tidak',
            'jawaban' => 'B', 'bobot' => 50, 'created_on' => time(), 'updated_on' => time(),
        ])->id_soal)->all();

        $this->attempt($siswa->id_mahasiswa, "$second,$first", "$second::N,$first:A:N", 'N')
            ->forceFill(['kunci_penilaian' => [$first => 'A', $second => 'A']])->save();
        $this->attempt($other->id_mahasiswa, (string) $first, "$first:B:N", 'N');
        $this->attempt($active->id_mahasiswa, (string) $second, "$second:B:N", 'Y');
    }

    public function test_analysis_uses_assigned_question_ids_and_keeps_the_key_from_grading(): void
    {
        $response = $this->actingAs($this->teacher)->get(route('hasilujian.analisis', $this->exam->id_ujian))
            ->assertOk()->assertSee('Pertanyaan Satu')->assertSee('Pertanyaan Dua')->assertViewHas('peserta', 2);
        [$first, $second] = $response->viewData('butir')->values()->all();

        $this->assertSame(2, $first['benar']);
        $this->assertSame(['A' => 1, 'B' => 1, 'C' => 0, 'D' => 0, 'E' => 0], $first['distribusi']);
        $this->assertSame(1, $second['peserta']);
        $this->assertSame(1, $second['kosong']);
        $this->assertSame(0, $second['benar']);
    }

    public function test_export_keeps_summary_and_includes_each_assigned_answer_in_detail(): void
    {
        $id = $this->exam->id_ujian;
        $this->actingAs($this->teacher)->get(route('hasilujian.export', [$id, 'mode' => 'summary']))
            ->assertOk()->assertDownload('Ujian distribusi.xlsx');
        $response = $this->get(route('hasilujian.export', [$id, 'mode' => 'detail']))
            ->assertOk()->assertDownload("ujian-{$id}-jawaban-detail.csv");
        $csv = substr($response->streamedContent(), 3);
        $rows = array_map(fn (string $line) => str_getcsv($line, ',', '"', ''), explode("\n", trim($csv)));
        $this->assertCount(4, $rows);
        $this->assertSame(['1', 'Pertanyaan Dua', '', 'A', 'Kosong', 'Saat dinilai'], [
            $rows[1][4], $rows[1][6], $rows[1][7], $rows[1][8], $rows[1][9], $rows[1][10],
        ]);
        $this->assertSame(['2', 'A', 'Benar'], [$rows[2][4], $rows[2][7], $rows[2][9]]);
        $this->assertSame(["'=Nama contoh", 'B', 'Bank soal saat ini'], [$rows[3][1], $rows[3][7], $rows[3][10]]);

        $this->actingAs($this->student)->get(route('hasilujian.export', [$id, 'mode' => 'detail']))->assertForbidden();
        $this->get(route('hasilujian.analisis', $id))->assertForbidden();
    }

    private function attempt(int $siswa, string $soal, string $jawaban, string $status): HasilUjian
    {
        return HasilUjian::create([
            'ujian_id' => $this->exam->id_ujian, 'mahasiswa_id' => $siswa,
            'list_soal' => $soal, 'list_jawaban' => $jawaban,
            'tgl_mulai' => now()->subMinutes(5), 'tgl_selesai' => now()->addMinutes(40), 'status' => $status,
        ]);
    }
}
