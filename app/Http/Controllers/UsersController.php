<?php

namespace App\Http\Controllers;

use App\Http\Requests\Users\ChangePasswordRequest;
use App\Http\Requests\Users\EditUserInfoRequest;
use App\Models\Group;
use App\Models\User;
use App\Services\DataTableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UsersController extends Controller
{
    public function __construct(protected DataTableService $dataTables)
    {
    }

    public function index(Request $request): View
    {
        $datakelas = DB::table('kelas')
            ->join('jurusan', 'kelas.jurusan_id', '=', 'jurusan.id_jurusan')
            ->select('kelas.*', 'jurusan.nama_jurusan')
            ->orderBy('kelas.nama_kelas')
            ->get();

        return view('users.data', [
            'user' => $request->user(),
            'judul' => 'User Management',
            'subjudul' => 'Data User',
            'datakelas' => $datakelas,
        ]);
    }

    public function data(Request $request, ?int $id = null): JsonResponse
    {
        $query = DB::table('users_groups')
            ->select(
                'users.id',
                'users.username',
                'users.first_name',
                'users.last_name',
                'users.email',
                DB::raw('FROM_UNIXTIME(users.created_on) as created_on'),
                'users.last_login',
                'users.active',
                'groups.name as level'
            )
            ->join('users', 'users_groups.user_id', '=', 'users.id')
            ->join('groups', 'users_groups.group_id', '=', 'groups.id');

        if ($id !== null) {
            $query->where('users.id', '!=', $id);
        }

        return $this->dataTables->make($request, $query, [
            'id' => 'users.id',
            'username' => 'users.username',
            'first_name' => 'users.first_name',
            'last_name' => 'users.last_name',
            'email' => 'users.email',
            'created_on' => 'users.created_on',
            'last_login' => 'users.last_login',
            'active' => 'users.active',
            'level' => 'groups.name',
        ]);
    }

    public function edit(Request $request, int $id): View
    {
        $authUser = $request->user();
        $targetUser = User::with('groups')->findOrFail($id);

        // Admin: semua akun. SPP: akun siswa. Lainnya: hanya akun sendiri.
        $boleh = $authUser->isAdmin()
            || (int) $authUser->id === $id
            || ($authUser->isSpp() && $targetUser->isMahasiswa());
        if (! $boleh) {
            abort(403, 'Akses Terlarang');
        }

        return view('users.edit', [
            'user' => $authUser,
            'judul' => 'User Management',
            'subjudul' => 'Edit Data User',
            'users' => $targetUser,
            'groups' => Group::all(),
            'level' => $targetUser->groups->first(),
        ]);
    }

    public function editInfo(EditUserInfoRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = User::findOrFail($validated['id']);

        $updated = $user->update([
            'username' => $validated['username'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
        ]);

        return response()->json(['status' => $updated]);
    }

    public function editStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:users,id'],
            'status' => ['required', 'in:0,1'],
        ]);

        $user = User::findOrFail($validated['id']);
        $updated = $user->update(['active' => (int) $validated['status']]);

        return response()->json(['status' => $updated]);
    }

    public function editLevel(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:users,id'],
            'level' => ['required', 'integer', 'exists:groups,id'],
        ]);

        $updated = DB::table('users_groups')
            ->where('user_id', $validated['id'])
            ->update(['group_id' => $validated['level']]);

        return response()->json(['status' => $updated >= 0]);
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        if (! Hash::check($validated['old'], $user->password)) {
            return response()->json([
                'status' => false,
                'msg' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['new']),
        ]);

        return response()->json(['status' => true]);
    }

    public function delete(int $id): JsonResponse
    {
        $user = User::find($id);
        if (! $user) {
            return response()->json(['status' => false]);
        }

        $user->groups()->detach();
        $deleted = (bool) $user->delete();

        return response()->json(['status' => $deleted]);
    }

    public function listSiswa(Request $request): View
    {
        return view('users.listsiswa', [
            'user' => $request->user(),
            'judul' => 'User Management',
            'subjudul' => 'Data Siswa',
        ]);
    }

    public function dataSiswa(Request $request, ?int $id = null): JsonResponse
    {
        $kelas = $request->input('idkelas');
        $status = $request->input('status');
        $jurusan = $request->input('jurusan');

        $query = DB::table('users_groups')
            ->select(
                'users.id',
                'a.nim',
                'a.nama',
                'b.nama_kelas',
                'c.nama_jurusan',
                'users.email',
                'users.last_login',
                'users.active'
            )
            ->join('users', 'users_groups.user_id', '=', 'users.id')
            ->join('mahasiswa as a', 'users.username', '=', 'a.nim')
            ->join('kelas as b', 'a.kelas_id', '=', 'b.id_kelas')
            ->join('jurusan as c', 'b.jurusan_id', '=', 'c.id_jurusan');

        if ($id !== null) {
            $query->where('users.id', '!=', $id);
        }
        if ($kelas !== null && $kelas !== '') {
            $query->where('b.code_kelas', $kelas);
        }
        if ($status !== null && $status !== '') {
            $query->where('users.active', $status);
        }
        if ($jurusan !== null && $jurusan !== '') {
            $query->where('b.jurusan_id', $jurusan);
        }

        return $this->dataTables->make($request, $query, [
            'id' => 'users.id',
            'nim' => 'a.nim',
            'nama' => 'a.nama',
            'nama_kelas' => 'b.nama_kelas',
            'nama_jurusan' => 'c.nama_jurusan',
            'email' => 'users.email',
            'last_login' => 'users.last_login',
            'active' => 'users.active',
        ]);
    }

    public function ubahStatus(Request $request): JsonResponse
    {
        $id = (int) $request->input('id');
        $status = (int) $request->input('status');
        $newStatus = $status === 1 ? 0 : 1;

        // SPP hanya mengatur status akun siswa
        if (! $request->user()->isAdmin() && ! User::find($id)?->isMahasiswa()) {
            return response()->json(['status' => false, 'msg' => 'Hanya akun siswa yang bisa diubah']);
        }

        $updated = User::where('id', $id)->update(['active' => $newStatus]);

        if ($updated) {
            return response()->json([
                'status' => true,
                'msg' => 'Berhasil Mengupdate Status',
            ]);
        }

        return response()->json([
            'status' => false,
            'msg' => 'Gagal Update Status',
        ]);
    }
}
