<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\Group;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService)
    {
    }

    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login', [
            'message' => session('message'),
        ]);
    }

    public function cekLogin(LoginRequest $request): JsonResponse
    {
        $identity = $request->validated('identity');
        $password = $request->validated('password');
        $remember = (bool) $request->boolean('remember');
        $ip = (string) $request->ip();

        if ($this->authService->isMaxLoginAttemptsExceeded($identity, $ip)) {
            return response()->json([
                'status' => false,
                'failed' => 'Terlalu banyak percobaan login. Silakan tunggu beberapa menit.',
            ]);
        }

        $user = User::where('email', $identity)->first();

        if ($user && Hash::check($password, $user->password)) {
            if ((int) $user->active !== 1) {
                return response()->json([
                    'status' => false,
                    'failed' => 'Akun Anda belum aktif.',
                ]);
            }

            Auth::login($user, $remember);
            $request->session()->regenerate();

            $user->update(['last_login' => time()]);
            $this->authService->clearLoginAttempts($identity);

            return response()->json([
                'status' => true,
                'url' => 'dashboard',
            ]);
        }

        $this->authService->recordLoginAttempt($identity, $ip);

        return response()->json([
            'status' => false,
            'failed' => 'Incorrect Login',
        ]);
    }

    public function cekAkses(): JsonResponse
    {
        $loggedIn = Auth::check();

        return response()->json([
            'status' => $loggedIn,
            'url' => $loggedIn ? 'dashboard' : 'auth',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function forgotPassword(): View
    {
        return view('auth.forgot_password', [
            'title' => 'Lupa Password',
            'identity_label' => 'Email',
            'type' => 'email',
            'message' => session('message'),
        ]);
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'identity' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->input('identity'))->first();

        if (! $user) {
            return redirect()->route('auth.forgot_password')
                ->with('message', 'Email tidak ditemukan.');
        }

        $token = Str::random(40);
        $user->update([
            'forgotten_password_code' => $token,
            'forgotten_password_time' => time(),
        ]);

        return redirect()->route('auth.forgot_password')
            ->with('success', 'Permintaan reset password berhasil diproses.');
    }

    public function resetPasswordForm(string $code): View|RedirectResponse
    {
        $user = User::where('forgotten_password_code', $code)->first();

        if (! $user || ($user->forgotten_password_time && time() - $user->forgotten_password_time > 1800)) {
            return redirect()->route('auth.forgot_password')
                ->with('message', 'Kode reset password tidak valid atau sudah kedaluwarsa.');
        }

        return view('auth.reset_password', [
            'title' => 'Reset Password',
            'code' => $code,
            'user_id' => $user->id,
            'min_password_length' => (int) config('cbt.min_password_length', 8),
            'message' => session('message'),
        ]);
    }

    public function resetPasswordSubmit(Request $request, string $code): RedirectResponse
    {
        $minLength = (int) config('cbt.min_password_length', 8);

        $request->validate([
            'user_id' => ['required', 'integer'],
            'new' => ['required', 'string', "min:{$minLength}", 'same:new_confirm'],
            'new_confirm' => ['required', 'string'],
        ]);

        $user = User::where('forgotten_password_code', $code)
            ->where('id', $request->input('user_id'))
            ->first();

        if (! $user) {
            return redirect()->route('auth.forgot_password')
                ->with('message', 'Token reset password tidak valid.');
        }

        $user->update([
            'password' => Hash::make($request->input('new')),
            'forgotten_password_code' => null,
            'forgotten_password_time' => null,
        ]);

        return redirect()->route('login')
            ->with('message', 'Password berhasil diubah. Silakan login.');
    }

    public function activate(int $id, ?string $code = null): RedirectResponse
    {
        $user = User::find($id);

        if (! $user) {
            return redirect()->route('auth.forgot_password')
                ->with('message', 'User tidak ditemukan.');
        }

        if ($code !== null && $user->activation_code === $code) {
            $user->update(['active' => 1, 'activation_code' => null]);

            return redirect()->route('login')->with('message', 'Akun berhasil diaktifkan.');
        }

        if (Auth::check() && Auth::user()->isAdmin()) {
            $user->update(['active' => 1, 'activation_code' => null]);

            return redirect()->route('login')->with('message', 'Akun berhasil diaktifkan.');
        }

        return redirect()->route('auth.forgot_password')
            ->with('message', 'Aktivasi akun gagal.');
    }

    public function daftar(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register', [
            'message' => session('message'),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswa,nim'],
            'nama' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:254', 'unique:mahasiswa,email'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id_kelas'],
        ]);

        $kelasId = $validated['kelas_id'] ?? Kelas::query()->value('id_kelas');
        if (! $kelasId) {
            return redirect()->route('auth.daftar')->with('message', 'Data kelas belum tersedia.');
        }

        Mahasiswa::create([
            'nim' => $validated['nim'],
            'email' => $validated['email'],
            'nama' => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'kelas_id' => $kelasId,
        ]);

        return redirect()->route('home');
    }
}
