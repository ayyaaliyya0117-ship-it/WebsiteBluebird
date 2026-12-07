<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\DriverNip;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $myFaqs = Faq::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('dashboard', compact('myFaqs'));
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = $request->user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto_profil')->store('profile-photos', 'public');
        $user->update(['foto_profil' => $path]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function deletePhoto(Request $request)
    {
        $user = $request->user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
            $user->update(['foto_profil' => null]);
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Foto profil berhasil dihapus.');
    }

    public function activateDriver(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:30',
        ], [
            'nip.required' => 'Nomor Induk Pengemudi (NIP) wajib diisi.',
        ]);

        $nip = strtoupper(trim($validated['nip']));

        $validDriverNip = DriverNip::where('nip', $nip)->exists()
            || Applicant::where('nip', $nip)->where('status', 'Diterima')->exists();

        if (! $validDriverNip) {
            return back()
                ->withInput()
                ->withErrors(['nip' => 'NIP tidak ditemukan atau belum terdaftar sebagai pengemudi resmi Bluebird.']);
        }

        $user = $request->user();

        $alreadyUsed = User::where('nip', $nip)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($alreadyUsed) {
            return back()
                ->withInput()
                ->withErrors(['nip' => 'NIP ini sudah terdaftar pada akun pengemudi lain.']);
        }

        $user->update([
            'role' => 'pengemudi',
            'nip' => $nip,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Selamat! Akun Anda sekarang aktif sebagai Pengemudi Bluebird.');
    }
}
