<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanduanTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_see_their_guide_and_cannot_open_staff_pages(): void
    {
        $this->withoutVite();

        $this->get(route('panduan'))->assertRedirect(route('login'));
        $this->actingAs($this->pengguna('mahasiswa'))->get(route('panduan'))
            ->assertOk()
            ->assertSee('Panduan Siswa')
            ->assertSee('id="cari-dan-mulai-ujian"', false)
            ->assertSee(asset('assets/panduan/siswa-jadwal.jpg'), false);
        $this->get(route('panduan', 'guru'))->assertNotFound();
        $this->get(route('panduan', 'impor-soal'))->assertNotFound();
    }

    public function test_staff_guides_link_to_resources_and_respect_roles(): void
    {
        $this->withoutVite();

        $this->actingAs($this->pengguna('dosen'))->get(route('panduan'))
            ->assertOk()
            ->assertSee('Panduan Guru dan Pengawas')
            ->assertSee(route('panduan', 'impor-soal'), false);
        $this->get(route('panduan', 'impor-soal'))
            ->assertOk()
            ->assertSee(asset('assets/panduan/contoh-pilihan-ganda.xlsx'), false)
            ->assertSee('id="baris-baru-dalam-satu-sel"', false);
        $this->get(route('panduan', 'admin'))->assertNotFound();

        $this->actingAs($this->pengguna('admin'))->get(route('panduan'))->assertOk()->assertSee('Panduan Admin');
        $this->get(route('panduan', 'guru'))->assertOk();

        $this->actingAs($this->pengguna('spp'))->get(route('panduan'))->assertOk()->assertSee('Panduan Petugas SPP');
        $this->get(route('panduan', 'siswa'))->assertOk();
    }

    private function pengguna(string $peran): User
    {
        $user = User::factory()->create(['active' => 1]);
        $group = Group::firstOrCreate(['name' => $peran], ['description' => $peran]);
        $user->groups()->attach($group);

        return $user;
    }
}
