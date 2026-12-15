<?php

namespace App\Http\Middleware;

use App\Models\HasilUjian;
use App\Models\KelasDosen;
use App\Models\Mahasiswa;
use App\Models\Ujian;
use App\Services\UjianService;
use Closure;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;

class EnsureExamSession
{
    public function __construct(protected UjianService $ujianService) {}

    /**
     * Protect exam sheet and submission endpoints for active student sessions.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $request->isMethod('get')) {
            return $this->handleSubmission($request, $next, $user?->username);
        }

        $mahasiswa = $user ? Mahasiswa::with('kelas.jurusan')->where('nim', $user->username)->first() : null;

        if (! $mahasiswa) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['status' => false, 'msg' => 'Data mahasiswa tidak ditemukan.'], 403);
            }

            return redirect()->route('ujian.list')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $request->attributes->set('current_mahasiswa', $mahasiswa);

        $key = (string) $request->query('key', '');
        if ($key === '') {
            return redirect()->route('ujian.list');
        }

        try {
            $ujianId = (int) Crypt::decryptString(rawurldecode($key));
        } catch (DecryptException) {
            return redirect()->route('ujian.list');
        }

        $ujian = Ujian::with(['dosen', 'matkul'])->find($ujianId);
        if (! $ujian || $ujian->status_ujian !== '1') {
            return redirect()->route('ujian.list');
        }

        $diampu = KelasDosen::where('dosen_id', $ujian->dosen_id)
            ->where('kelas_id', $mahasiswa->kelas_id)
            ->exists();

        if (! $diampu) {
            abort(403, 'Ujian ini tidak tersedia untuk kelas Anda.');
        }

        $hasil = HasilUjian::where('ujian_id', $ujianId)
            ->where('mahasiswa_id', $mahasiswa->id_mahasiswa)
            ->first();

        if (! $hasil) {
            // Memulai ujian baru: wajib sudah lolos token & masih dalam jadwal.
            // Melanjutkan ujian yang sudah berjalan (refresh/crash) tidak perlu token lagi.
            if (! $request->session()->has("exam_token_verified_{$ujianId}")) {
                return redirect()->route('ujian.token', ['id' => $ujianId]);
            }
            if ($this->ujianService->alasanTidakBisaMulai($ujian, 300) !== null) {
                return redirect()->route('ujian.list');
            }
        } else {
            if ($hasil->status !== 'Y' || $this->ujianService->waktuHabis($hasil)) {
                if ($hasil->status === 'Y') {
                    $this->ujianService->selesaikanUjian($hasil->id);
                }

                return redirect()->route('ujian.list');
            }
        }

        $request->attributes->set('current_ujian', $ujian);
        $request->attributes->set('current_hasil_ujian', $hasil);

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store');

        return $response;
    }

    private function handleSubmission(Request $request, Closure $next, ?string $username): Response
    {
        $mahasiswaId = Mahasiswa::where('nim', $username)->value('id_mahasiswa');
        if ($mahasiswaId === null) {
            return response()->json(['status' => false, 'msg' => 'Data mahasiswa tidak ditemukan.'], 403);
        }

        $encryptedId = $request->input('id');
        if (! is_string($encryptedId) || $encryptedId === '') {
            return response()->json(['status' => false, 'msg' => 'Data ujian tidak ditemukan']);
        }

        try {
            $tesId = (int) Crypt::decryptString($encryptedId);
        } catch (DecryptException) {
            return response()->json(['status' => false, 'msg' => 'Data ujian tidak ditemukan']);
        }

        $request->attributes->set('current_tes_id', $tesId);
        $request->attributes->set('current_mahasiswa_id', (int) $mahasiswaId);

        return $next($request);
    }
}
