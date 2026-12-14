<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Pembatasan data milik dosen: admin boleh semua, dosen hanya data dengan dosen_id miliknya.
 */
trait MilikDosen
{
    protected function dosenLogin(Request $request): ?Dosen
    {
        return Dosen::where('nip', $request->user()->username)->first();
    }

    /**
     * Dosen login wajib ada (untuk aksi yang membuat data atas nama dosen).
     */
    protected function wajibDosenLogin(Request $request): Dosen
    {
        return $this->dosenLogin($request) ?? abort(403, 'Data guru untuk akun ini tidak ditemukan.');
    }

    protected function wajibMilikDosen(Request $request, ?object $row): void
    {
        if (! $row) {
            abort(404);
        }
        if ($request->user()->isAdmin()) {
            return;
        }

        $dosen = $this->dosenLogin($request);
        if (! $dosen || (int) $row->dosen_id !== (int) $dosen->id_dosen) {
            abort(403, 'Data ini bukan milik Anda.');
        }
    }

    /**
     * Nama bab yang sudah dipakai (untuk pilihan di form soal). Dosen: babnya sendiri; admin: semua.
     *
     * @return array<int, string>
     */
    protected function daftarBab(Request $request, string $tabel): array
    {
        $query = DB::table($tabel)->whereNotNull('bab')->where('bab', '!=', '');

        return $this->batasiMilikDosen($request, $query)->distinct()->orderBy('bab')->pluck('bab')->all();
    }

    /**
     * Batasi query ke data milik dosen login. Admin tidak dibatasi.
     *
     * @template TQuery of \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder
     *
     * @param  TQuery  $query
     * @return TQuery
     */
    protected function batasiMilikDosen(Request $request, $query, string $kolom = 'dosen_id')
    {
        if (! $request->user()->isAdmin()) {
            $query->where($kolom, (int) ($this->dosenLogin($request)?->id_dosen ?? 0));
        }

        return $query;
    }
}
