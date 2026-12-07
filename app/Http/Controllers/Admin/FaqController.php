<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::orderBy('urutan')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.faqs.index', compact('faqs'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'jawaban' => 'required|string',
            'urutan' => 'required|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $faq->update($validated);

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'Jawaban FAQ berhasil disimpan.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil dihapus.');
    }
}
