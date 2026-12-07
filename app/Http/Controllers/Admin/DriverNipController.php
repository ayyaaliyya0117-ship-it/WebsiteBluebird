<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DriverNip;
use App\Models\User;
use Illuminate\Http\Request;

class DriverNipController extends Controller
{
    public function index()
    {
        $drivers = DriverNip::latest()->get();
        $usedNips = User::whereNotNull('nip')->pluck('email', 'nip');

        return view('admin.drivers.index', compact('drivers', 'usedNips'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:30',
            'nama' => 'nullable|string|max:255',
        ], [
            'nip.required' => 'NIP wajib diisi.',
        ]);

        $nip = strtoupper(trim($validated['nip']));

        if (DriverNip::where('nip', $nip)->exists()) {
            return back()
                ->withInput()
                ->withErrors(['nip' => 'NIP tersebut sudah terdaftar.']);
        }

        DriverNip::create([
            'nip' => $nip,
            'nama' => filled($validated['nama'] ?? null) ? trim($validated['nama']) : null,
        ]);

        return redirect()
            ->route('admin.drivers.index')
            ->with('success', "NIP {$nip} berhasil ditambahkan. Pengemudi kini dapat mendaftar akun menggunakan NIP ini.");
    }

    public function destroy(DriverNip $driver)
    {
        $driver->delete();

        return redirect()
            ->route('admin.drivers.index')
            ->with('success', 'Data NIP pengemudi berhasil dihapus.');
    }
}
