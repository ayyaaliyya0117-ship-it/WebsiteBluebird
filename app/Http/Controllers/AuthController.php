<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\DriverNip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ===== REGISTER =====

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'nullable|in:user,pengemudi',
            'nip' => 'nullable|string|max:30',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Jika Anda sudah punya akun Pelamar dan baru menerima NIP, silakan Login lalu masukkan NIP di halaman Akun Saya.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $role = $validated['role'] ?? 'user';
        $nip = null;

        if ($role === 'pengemudi') {
            $nip = strtoupper(trim((string) ($validated['nip'] ?? '')));

            if ($nip === '') {
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors(['nip' => 'Nomor Induk Pengemudi (NIP) wajib diisi untuk mendaftar sebagai pengemudi.']);
            }

            $validDriverNip = DriverNip::where('nip', $nip)->exists()
                || Applicant::where('nip', $nip)->where('status', 'Diterima')->exists();

            if (! $validDriverNip) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors(['nip' => 'NIP tidak ditemukan atau belum terdaftar sebagai pengemudi resmi Bluebird.']);
            }

            if (User::where('nip', $nip)->exists()) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors(['nip' => 'NIP ini sudah terdaftar pada akun pengemudi lain.']);
            }
        }

        // PENTING: role hanya boleh "user" atau "pengemudi", tidak bisa "admin"
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'nip' => $nip,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }

    // ===== LOGIN (dipakai bersama oleh admin & user biasa) =====

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Arahkan sesuai role masing-masing
        if (Auth::user()->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        $request->session()->forget('url.intended');

        return redirect()->route('dashboard');
    }

    // ===== LOGOUT (dipakai bersama) =====

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda sudah keluar.');
    }

    // ===== LUPA & RESET PASSWORD =====

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function verifyForgotPassword(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user = User::where('email', trim($validated['email']))->first();

        if (! $user || mb_strtolower(trim($user->name)) !== mb_strtolower(trim($validated['name']))) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Nama lengkap dan email tidak cocok dengan akun terdaftar.',
                ]);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        return redirect()->route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|max:255',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', trim($validated['email']))
            ->first();

        $isValid = $record
            && $record->created_at
            && Carbon::parse($record->created_at)->addMinutes(60)->isFuture()
            && Hash::check($validated['token'], $record->token);

        if (! $isValid) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Link atau token reset password tidak valid atau sudah kedaluwarsa. Silakan ulangi dari halaman Lupa Password.',
                ]);
        }

        $user = User::where('email', trim($validated['email']))->first();

        if (! $user) {
            return back()
                ->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->delete();

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diperbarui. Silakan login dengan password baru.');
    }
}