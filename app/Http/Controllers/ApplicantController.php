<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\DriverNip;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    private const NOMOR_WHATSAPP = '6289682733661';

    // Menampilkan formulir pendaftaran
    public function create(Request $request)
    {
        $recentApplicant = $this->findRecentApplicantForVisitor($request);
        $nextAvailableAt = $recentApplicant?->created_at?->copy()->addDays(7);

        return view('pendaftaran', compact('recentApplicant', 'nextAvailableAt'));
    }

    // Menyimpan pendaftaran dari halaman pengunjung
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'umur' => 'required|integer|min:23|max:70',
            'domisili' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string|max:1000',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'nomor_hp.regex' => 'Nomor HP hanya boleh berisi angka (minimal 9 digit).',
            'umur.min' => 'Usia minimal pendaftar adalah 23 tahun.',
        ]);

        $recentApplicant = $this->findRecentDuplicate($request, $validated['nomor_hp'], $validated['email'] ?? null);

        if ($recentApplicant) {
            $nextDate = $recentApplicant->created_at->copy()->addDays(7)->format('d-m-Y H:i');

            return back()
                ->withInput()
                ->withErrors([
                    'duplicate' => "Anda sudah mengirim pendaftaran pada {$recentApplicant->created_at->format('d-m-Y')} (ID #{$recentApplicant->id}). Untuk mencegah data ganda, Anda dapat mendaftar lagi minimal 7 hari setelah pendaftaran sebelumnya (mulai {$nextDate}).",
                ]);
        }

        $validated['user_id'] = $request->user()?->id;

        // Data tersimpan DULU di database
        $applicant = Applicant::create($validated);

        $pesan = "Halo, saya ingin melanjutkan pendaftaran Pengemudi Bluebird Pool Depok.\n\n"
            . "ID Pendaftaran: #{$applicant->id}\n"
            . "Nama: {$applicant->nama}\n"
            . "Nomor HP: {$applicant->nomor_hp}\n"
            . "Umur: {$applicant->umur}\n"
            . "Domisili: {$applicant->domisili}";

        $waUrl = 'https://wa.me/' . self::NOMOR_WHATSAPP . '?text=' . rawurlencode($pesan);

        $request->session()->put('recent_applicant_id', $applicant->id);

        // Tampilkan notifikasi berhasil + tombol lanjut ke WhatsApp
        return redirect()
            ->route('pendaftaran')
            ->withCookie(cookie('recent_applicant_id', (string) $applicant->id, 60 * 24 * 7))
            ->with('success', 'Pendaftaran berhasil disimpan.')
            ->with('applicant_id', $applicant->id)
            ->with('wa_url', $waUrl);
    }

    private function findRecentApplicantForVisitor(Request $request): ?Applicant
    {
        $cutoff = now()->subDays(7);

        if ($request->user()) {
            $byUser = Applicant::where('user_id', $request->user()->id)
                ->where('created_at', '>=', $cutoff)
                ->latest()
                ->first();

            if ($byUser) {
                return $byUser;
            }
        }

        $trackedId = $request->session()->get('recent_applicant_id')
            ?? $request->cookie('recent_applicant_id');

        if (is_numeric($trackedId)) {
            return Applicant::where('id', (int) $trackedId)
                ->where('created_at', '>=', $cutoff)
                ->first();
        }

        return null;
    }

    private function findRecentDuplicate(Request $request, string $phone, ?string $email): ?Applicant
    {
        $byVisitor = $this->findRecentApplicantForVisitor($request);
        if ($byVisitor) {
            return $byVisitor;
        }

        $cutoff = now()->subDays(7);
        $targetPhone = $this->normalizePhone($phone);
        $targetEmail = filled($email) ? mb_strtolower(trim($email)) : null;

        return Applicant::where('created_at', '>=', $cutoff)
            ->latest()
            ->get()
            ->first(function (Applicant $item) use ($targetPhone, $targetEmail) {
                if ($this->normalizePhone((string) $item->nomor_hp) === $targetPhone) {
                    return true;
                }

                if ($targetEmail && filled($item->email) && mb_strtolower(trim($item->email)) === $targetEmail) {
                    return true;
                }

                return false;
            });
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        return $digits;
    }

    // Menampilkan semua data pelamar
    public function index(Request $request)
    {
        $query = Applicant::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nomor_hp', 'like', "%{$search}%")
                    ->orWhere('domisili', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pelamar = $query->latest()->paginate(10)->withQueryString();

        return view('admin.applicants.index', compact('pelamar'));
    }

    // Melihat detail satu pelamar
    public function show(Applicant $applicant)
    {
        return view('admin.applicants.show', compact('applicant'));
    }

    // Mengubah status dan jadwal interview
    public function update(Request $request, Applicant $applicant)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Diterima,Ditolak',
            'jadwal_interview' => 'nullable|date',
        ]);

        if ($validated['status'] === 'Diterima' && blank($applicant->nip)) {
            $validated['nip'] = $this->generateUniqueNip($applicant->id);
        }

        $applicant->update($validated);

        if ($applicant->status === 'Diterima' && filled($applicant->nip)) {
            DriverNip::firstOrCreate(
                ['nip' => $applicant->nip],
                [
                    'nama' => $applicant->nama,
                    'applicant_id' => $applicant->id,
                ]
            );
        }

        return redirect()
            ->route('admin.applicants.show', $applicant->id)
            ->with('success', 'Data pelamar berhasil diperbarui.');
    }

    private function generateUniqueNip(int $seedId): string
    {
        $counter = $seedId;

        do {
            $candidate = sprintf('BB-DPK-%04d', $counter);
            $counter++;
        } while (Applicant::where('nip', $candidate)->exists() || DriverNip::where('nip', $candidate)->exists());

        return $candidate;
    }

    // Menghapus data pelamar
    public function destroy(Applicant $applicant)
    {
        $applicant->delete();

        return redirect()
            ->route('admin.applicants.index')
            ->with('success', 'Data pelamar berhasil dihapus.');
    }
}
