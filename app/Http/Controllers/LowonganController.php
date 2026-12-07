<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $faqs = Faq::where('is_active', true)
            ->where('jawaban', '!=', '')
            ->orderBy('urutan')
            ->orderByDesc('created_at')
            ->get();

        $userId = $request->user()?->id;

        if ($userId) {
            $myFaqs = Faq::where('user_id', $userId)
                ->latest()
                ->get();
        } else {
            $sessionFaqIds = (array) $request->session()->get('my_faq_ids', []);
            $cookieFaqIds = json_decode((string) $request->cookie('my_faq_ids', '[]'), true);
            $trackedFaqIds = array_values(array_unique(array_filter(
                array_merge($sessionFaqIds, is_array($cookieFaqIds) ? $cookieFaqIds : []),
                'is_numeric'
            )));

            $myFaqs = count($trackedFaqIds)
                ? Faq::whereNull('user_id')->whereIn('id', $trackedFaqIds)->latest()->get()
                : collect();
        }

        $testimonials = Testimonial::where('is_active', true)
            ->latest()
            ->get();

        return view('lowongan', compact('faqs', 'myFaqs', 'testimonials'));
    }

    public function storeFaq(Request $request)
    {
        $validated = $request->validateWithBag('faq', [
            'pertanyaan' => 'required|string|max:255',
        ]);

        $userId = $request->user()?->id;

        $faq = Faq::create([
            'user_id' => $userId,
            'pertanyaan' => $validated['pertanyaan'],
            'jawaban' => '',
            'urutan' => 0,
            'is_active' => false,
        ]);

        if ($userId) {
            return redirect('/#faq')
                ->with('faq_success', 'Pertanyaan Anda berhasil dikirim dan menunggu jawaban admin.');
        }

        $request->session()->push('my_faq_ids', $faq->id);

        $existingCookieIds = json_decode((string) $request->cookie('my_faq_ids', '[]'), true);
        $cookieIds = array_values(array_unique(array_merge(
            is_array($existingCookieIds) ? $existingCookieIds : [],
            [$faq->id]
        )));

        return redirect('/#faq')
            ->withCookie(cookie('my_faq_ids', json_encode($cookieIds), 60 * 24 * 30))
            ->with('faq_success', 'Pertanyaan Anda berhasil dikirim dan menunggu jawaban admin.');
    }

    public function storeTestimonial(Request $request)
    {
        $validated = $request->validateWithBag('testimonial', [
            'nama' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'isi_testimoni' => 'required|string|max:1000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'jabatan' => filled($validated['jabatan'] ?? null)
                ? $validated['jabatan']
                : 'Pengemudi Bluebird',
            'isi_testimoni' => $validated['isi_testimoni'],
            'is_active' => true,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return redirect('/#testimoni')
            ->with('testimonial_success', 'Terima kasih! Testimoni Anda berhasil dikirim.');
    }
}
