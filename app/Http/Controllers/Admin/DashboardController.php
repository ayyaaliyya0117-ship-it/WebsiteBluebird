<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Faq;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalPelamar' => Applicant::count(),
            'pelamarMenunggu' => Applicant::where('status', 'Menunggu')->count(),
            'pelamarDiproses' => Applicant::where('status', 'Diproses')->count(),
            'pelamarDiterima' => Applicant::where('status', 'Diterima')->count(),
            'pelamarDitolak' => Applicant::where('status', 'Ditolak')->count(),
            'totalTestimoni' => Testimonial::count(),
            'totalFaq' => Faq::count(),
            'pelamarTerbaru' => Applicant::latest()->take(5)->get(),
        ]);
    }
}
