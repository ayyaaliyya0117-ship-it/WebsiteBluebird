<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant;

class ApplicantTrackingController extends Controller
{
    public function index()
    {
        return view('cek-status');
    }

    public function check(Request $request)
    {
        $request->validate([
            'id_pendaftaran' => 'required|integer',
            'nomor_hp' => 'required|string|max:30',
        ]);

        $applicant = Applicant::find($request->id_pendaftaran);

        if (!$applicant) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_pendaftaran' => 'Data pendaftaran tidak ditemukan.'
                ]);
        }

        if ($this->normalizePhone((string) $applicant->nomor_hp) !== $this->normalizePhone((string) $request->nomor_hp)) {
            return back()
                ->withInput()
                ->withErrors([
                    'nomor_hp' => 'Nomor HP tidak sesuai dengan data pendaftaran.'
                ]);
        }

        return view('cek-status', compact('applicant'));
    }

    public function forgotId(Request $request)
    {
        $validated = $request->validateWithBag('forgot', [
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:30',
        ]);

        $targetPhone = $this->normalizePhone($validated['nomor_hp']);
        $targetName = mb_strtolower(trim($validated['nama']));

        $applicant = Applicant::query()
            ->whereRaw('LOWER(TRIM(nama)) = ?', [$targetName])
            ->latest('id')
            ->get()
            ->first(fn (Applicant $item) => $this->normalizePhone((string) $item->nomor_hp) === $targetPhone);

        if (!$applicant) {
            return back()
                ->withInput()
                ->withErrors([
                    'lookup' => 'Data pendaftaran dengan nama dan nomor HP tersebut tidak ditemukan. Periksa kembali penulisan atau hubungi HR via WhatsApp.',
                ], 'forgot');
        }

        return redirect()
            ->route('cek-status')
            ->with('found_id', $applicant->id)
            ->with('found_nama', $applicant->nama)
            ->with('found_phone', $applicant->nomor_hp);
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        return $digits;
    }
}
