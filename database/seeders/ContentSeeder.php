<?php

namespace Database\Seeders;

use App\Models\Applicant;
use App\Models\Faq;
use App\Models\JobVacancy;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['Apa saja syarat mendaftar sebagai pengemudi?', 'Pria atau wanita, usia minimal 23 tahun, memiliki KTP dan SIM A aktif, serta HP Android minimal RAM 4GB (Android 11+).', 1],
            ['Bagaimana proses pendaftarannya?', 'Daftar online, interview dengan tim HR, test drive di area pool, lalu training resmi dari perusahaan.', 2],
            ['Apakah tersedia mess untuk pengemudi?', 'Ya, tersedia mess lengkap dengan loker penyimpanan barang pribadi.', 3],
            ['Bagaimana sistem penghasilannya?', 'Penghasilan harian ditambah bonus bulanan sesuai kebijakan perusahaan.', 4],
        ];

        foreach ($faqs as [$pertanyaan, $jawaban, $urutan]) {
            Faq::updateOrCreate(
                ['pertanyaan' => $pertanyaan],
                ['jawaban' => $jawaban, 'urutan' => $urutan, 'is_active' => true]
            );
        }

        Testimonial::updateOrCreate(
            ['nama' => 'Contoh Pengemudi'],
            [
                'jabatan' => 'Pengemudi Bluebird',
                'isi_testimoni' => 'Lingkungan kerjanya kekeluargaan dan fasilitasnya lengkap. (Contoh data, silakan ganti dari panel admin.)',
                'is_active' => true,
            ]
        );

        JobVacancy::updateOrCreate(
            ['judul' => 'Pengemudi Taksi Bluebird'],
            [
                'lokasi' => 'Pool Siliwangi Depok',
                'deskripsi' => 'Bergabunglah sebagai pengemudi taksi Bluebird di Pool Siliwangi Depok.',
                'persyaratan' => "Usia minimal 23 tahun\nKTP & SIM A aktif\nHP Android min. RAM 4GB (Android 11+)",
                'fasilitas' => "Jaminan kesehatan\nBeasiswa anak\nMess dengan loker",
                'is_active' => true,
            ]
        );

        Applicant::firstOrCreate(
            ['nomor_hp' => '081234567890'],
            [
                'nama' => 'Contoh Pendaftar',
                'umur' => 28,
                'domisili' => 'Depok',
                'status' => 'Menunggu',
            ]
        );
    }
}
