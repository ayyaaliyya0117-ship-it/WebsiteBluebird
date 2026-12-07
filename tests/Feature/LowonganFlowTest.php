<?php

namespace Tests\Feature;

use App\Models\Applicant;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LowonganFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'email' => 'admin@bluebird.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);
    }

    public function test_public_home_page_displays_faqs_testimonials_and_nav_dropdown(): void
    {
        Faq::create([
            'pertanyaan' => 'Apakah ada mess?',
            'jawaban' => 'Ya, tersedia mess.',
            'urutan' => 1,
            'is_active' => true,
        ]);

        Testimonial::create([
            'nama' => 'Budi Santoso',
            'jabatan' => 'Pengemudi Bluebird',
            'isi_testimoni' => 'Kerja nyaman dan penghasilan jelas.',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $response->assertDontSee('Lowongan Tersedia');
        $response->assertSee('Apakah ada mess?');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Cek Status');
        $response->assertSee('Login');
        $response->assertSee('Daftar Akun');
    }

    public function test_applicant_can_register_check_status_and_recover_forgotten_id(): void
    {
        $this->get('/pendaftaran')->assertStatus(200);

        $response = $this->post('/pendaftaran', [
            'nama' => 'Andi Wijaya',
            'nomor_hp' => '081234567890',
            'umur' => 27,
            'domisili' => 'Depok',
            'email' => 'andi@example.com',
            'alamat' => 'Jl. Margonda',
            'catatan' => 'Siap bekerja',
        ]);

        $response->assertRedirect(route('pendaftaran'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('applicant_id');
        $response->assertSessionHas('wa_url');

        $applicant = Applicant::firstOrFail();

        // First visit after redirect shows success + WhatsApp button; subsequent visit shows 7-day cooldown notice
        $this->get('/pendaftaran')
            ->assertStatus(200)
            ->assertSee('Lanjutkan Pendaftaran via WhatsApp');

        $this->get('/pendaftaran')
            ->assertStatus(200)
            ->assertSee('Anda Sudah Mengirim Pendaftaran');

        // Re-submitting within 7 days (even from a fresh session with same phone) is blocked
        $this->withSession([])
            ->post('/pendaftaran', [
                'nama' => 'Andi Wijaya',
                'nomor_hp' => '+6281234567890',
                'umur' => 27,
                'domisili' => 'Depok',
            ])
            ->assertSessionHasErrors('duplicate');

        $this->assertSame(1, Applicant::count());

        // After 7 days, re-submitting is allowed again
        $applicant->forceFill(['created_at' => now()->subDays(8)])->save();
        $this->withSession([])
            ->post('/pendaftaran', [
                'nama' => 'Andi Wijaya',
                'nomor_hp' => '081234567890',
                'umur' => 27,
                'domisili' => 'Depok',
            ])
            ->assertSessionHas('success');

        $this->assertSame(2, Applicant::count());

        $this->get('/cek-status')
            ->assertStatus(200)
            ->assertSee('Lupa ID Pendaftaran?');

        $checkLocal = $this->post('/cek-status', [
            'id_pendaftaran' => $applicant->id,
            'nomor_hp' => '0812-3456-7890',
        ]);
        $checkLocal->assertStatus(200)->assertSee('Andi Wijaya');

        $checkIntl = $this->post('/cek-status', [
            'id_pendaftaran' => $applicant->id,
            'nomor_hp' => '+6281234567890',
        ]);
        $checkIntl->assertStatus(200)->assertSee('Andi Wijaya');

        $forgotSuccess = $this->post('/cek-status/lupa-id', [
            'nama' => 'andi wijaya',
            'nomor_hp' => '+6281234567890',
        ]);
        $forgotSuccess->assertRedirect(route('cek-status'));
        $forgotSuccess->assertSessionHas('found_id', Applicant::latest('id')->first()->id);

        $forgotMissing = $this->post('/cek-status/lupa-id', [
            'nama' => 'Tidak Ada',
            'nomor_hp' => '081111111111',
        ]);
        $forgotMissing->assertSessionHasErrorsIn('forgot', ['lookup']);
    }

    public function test_guest_and_user_redirects_and_admin_crud_work(): void
    {
        // Guest redirects to named route 'login' (previously crashed with admin.login)
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $loginPage = $this->get('/login')->assertStatus(200)->assertSee('Lupa Password?');
        $this->assertStringContainsString('no-store', (string) $loginPage->headers->get('Cache-Control'));
        $this->get('/lupa-password')->assertStatus(200);
        $this->get('/register')->assertStatus(200);

        // Regular user login & access
        $user = User::create([
            'name' => 'Pelamar User',
            'email' => 'user@bluebird.test',
            'password' => Hash::make('secret123'),
            'role' => 'user',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertStatus(200);
        $this->get('/login')->assertRedirect(route('dashboard'));
        $this->get('/admin/dashboard')->assertStatus(403);
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        // Admin login & access
        $admin = $this->createAdmin();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/login')->assertRedirect(route('admin.dashboard'));

        // Applicants CRUD
        $applicant = Applicant::create([
            'nama' => 'Pelamar Satu',
            'nomor_hp' => '081299998888',
            'umur' => 30,
            'domisili' => 'Bogor',
            'status' => 'Menunggu',
        ]);

        $this->get('/admin/pelamar')->assertStatus(200)->assertSee('Pelamar Satu');
        $this->get("/admin/pelamar/{$applicant->id}")->assertStatus(200)->assertSee('Pelamar Satu');
        $this->put("/admin/pelamar/{$applicant->id}", [
            'status' => 'Diproses',
            'jadwal_interview' => '2026-12-10T10:00',
        ])->assertRedirect(route('admin.applicants.show', $applicant->id));
        $this->assertDatabaseHas('applicants', ['id' => $applicant->id, 'status' => 'Diproses']);
        $this->delete("/admin/pelamar/{$applicant->id}")->assertRedirect(route('admin.applicants.index'));

        // Guest cannot submit FAQ without logging in
        $this->post('/logout');
        $this->post('/faq', [
            'pertanyaan' => 'Pertanyaan tamu?',
        ])->assertRedirect(route('login'));

        // Logged-in user can submit FAQ & Admin answers/activates
        $this->actingAs($user)
            ->post('/faq', [
                'pertanyaan' => 'Apakah butuh pengalaman?',
            ])->assertRedirect('/#faq');
        $faq = Faq::firstOrFail();
        $this->assertSame('', $faq->jawaban);
        $this->assertFalse($faq->is_active);
        $this->assertSame($user->id, $faq->user_id);

        // Unanswered FAQ should not appear to other visitors/users
        $this->actingAs($admin)
            ->get('/')
            ->assertDontSee('Apakah butuh pengalaman?');

        // Admin answers & activates FAQ (cannot change question or create FAQ)
        $this->actingAs($admin);
        $this->get('/admin/faq')->assertStatus(200)->assertSee('Apakah butuh pengalaman?');
        $this->post('/admin/faq', ['pertanyaan' => 'X'])->assertStatus(405);
        $this->put("/admin/faq/{$faq->id}", [
            'jawaban' => 'Tidak wajib, ada training resmi.',
            'urutan' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'pertanyaan' => 'Apakah butuh pengalaman?',
            'jawaban' => 'Tidak wajib, ada training resmi.',
            'is_active' => true,
        ]);
        $this->get('/')->assertSee('Apakah butuh pengalaman?');
        $this->delete("/admin/faq/{$faq->id}")->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);

        // Private FAQ answer (is_active = false): visible to sender, hidden from other visitors
        $this->actingAs($user)
            ->post('/faq', ['pertanyaan' => 'Pertanyaan pribadi saya?'])
            ->assertRedirect('/#faq');
        $privateFaq = Faq::where('pertanyaan', 'Pertanyaan pribadi saya?')->firstOrFail();
        $this->assertSame($user->id, $privateFaq->user_id);

        $this->actingAs($admin)
            ->put("/admin/faq/{$privateFaq->id}", [
                'jawaban' => 'Jawaban khusus untuk Anda.',
                'urutan' => 0,
            ])
            ->assertRedirect(route('admin.faqs.index'));

        $this->actingAs($user)
            ->get('/')
            ->assertSee('Jawaban khusus untuk Anda.')
            ->assertSee('Dijawab Admin (Khusus Anda)');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertSee('Pertanyaan Saya')
            ->assertSee('Jawaban Admin:')
            ->assertSee('Jawaban khusus untuk Anda.');

        $this->post('/logout');
        $this->withSession([])
            ->get('/')
            ->assertDontSee('Jawaban khusus untuk Anda.');

        // New user account should not see other user's or guest's private FAQ even with browser cookie
        $otherUser = User::create([
            'name' => 'Akun Baru',
            'email' => 'baru@bluebird.test',
            'password' => Hash::make('secret123'),
            'role' => 'user',
        ]);
        $this->actingAs($otherUser)
            ->withCookie('my_faq_ids', json_encode([$privateFaq->id]))
            ->get('/dashboard')
            ->assertDontSee('Jawaban khusus untuk Anda.')
            ->assertDontSee('Pertanyaan pribadi saya?');

        $this->actingAs($admin);

        // Guest & regular user cannot submit testimonial
        $this->post('/logout')->assertRedirect(route('login'));
        $this->post('/testimoni', [
            'nama' => 'Tamu',
            'isi_testimoni' => 'Tidak boleh.',
        ])->assertRedirect(route('login'));

        $this->actingAs($user)
            ->post('/testimoni', [
                'nama' => 'Pelamar',
                'isi_testimoni' => 'Tidak boleh.',
            ])
            ->assertStatus(403);

        $this->post('/logout')->assertRedirect(route('login'));

        // Register as pengemudi requires valid accepted NIP
        $this->post('/register', [
            'name' => 'Asal Masuk',
            'email' => 'asal@bluebird.test',
            'role' => 'pengemudi',
            'nip' => 'BB-TIDAK-ADA',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('nip');

        // Admin accepts an applicant -> NIP is generated automatically
        $acceptedApplicant = Applicant::create([
            'nama' => 'Dedi',
            'nomor_hp' => '081277776666',
            'umur' => 32,
            'domisili' => 'Depok',
            'status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->put("/admin/pelamar/{$acceptedApplicant->id}", [
                'status' => 'Diterima',
            ])
            ->assertRedirect(route('admin.applicants.show', $acceptedApplicant->id));

        $acceptedApplicant->refresh();
        $this->assertNotNull($acceptedApplicant->nip);

        $this->post('/logout');

        // Accepted applicant sees NIP on cek-status
        $this->post('/cek-status', [
            'id_pendaftaran' => $acceptedApplicant->id,
            'nomor_hp' => '081277776666',
        ])->assertStatus(200)->assertSee($acceptedApplicant->nip);

        // Register as pengemudi WITH valid accepted NIP -> succeeds
        $this->post('/register', [
            'name' => 'Dedi',
            'email' => 'dedi.driver@bluebird.test',
            'role' => 'pengemudi',
            'nip' => strtolower($acceptedApplicant->nip),
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'dedi.driver@bluebird.test',
            'role' => 'pengemudi',
            'nip' => $acceptedApplicant->nip,
        ]);

        // Reusing the same NIP for another account is rejected
        $this->post('/logout');
        $this->post('/register', [
            'name' => 'Duplikat',
            'email' => 'duplikat@bluebird.test',
            'role' => 'pengemudi',
            'nip' => $acceptedApplicant->nip,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('nip');

        // Log back in as Dedi to test photo & testimonial
        $this->post('/login', [
            'email' => 'dedi.driver@bluebird.test',
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        // Profile photo upload & delete on Akun Saya
        Storage::fake('public');
        $this->post('/dashboard/foto-profil', [
            'foto_profil' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertRedirect(route('dashboard'));
        $driver = User::where('email', 'dedi.driver@bluebird.test')->firstOrFail();
        $this->assertNotNull($driver->foto_profil);
        Storage::disk('public')->assertExists($driver->foto_profil);
        $this->get('/dashboard')->assertSee('storage/' . $driver->foto_profil);

        $oldPhoto = $driver->foto_profil;
        $this->delete('/dashboard/foto-profil')->assertRedirect(route('dashboard'));
        $this->assertNull($driver->fresh()->foto_profil);
        Storage::disk('public')->assertMissing($oldPhoto);

        // Public Testimonial submission by pengemudi & admin delete-only
        $this->get('/')
            ->assertSee('Bagikan Pengalaman Anda')
            ->assertDontSee('Daftar Kerja')
            ->assertDontSee('Daftar Sekarang');
        $this->post('/testimoni', [
            'nama' => 'Dedi',
            'jabatan' => '',
            'isi_testimoni' => 'Armada selalu terawat.',
            'foto' => UploadedFile::fake()->image('driver.jpg'),
        ])->assertRedirect('/#testimoni');
        $testimonial = Testimonial::firstOrFail();
        $this->assertSame('Pengemudi Bluebird', $testimonial->jabatan);
        Storage::disk('public')->assertExists($testimonial->foto);

        $this->post('/logout')->assertRedirect(route('login'));

        // Re-login as admin to manage/delete testimonial
        $this->actingAs($admin);
        $this->get('/admin/testimoni')->assertStatus(200)->assertSee('Dedi');
        $this->post('/admin/testimoni', ['nama' => 'X'])->assertStatus(405);
        $this->put("/admin/testimoni/{$testimonial->id}", ['nama' => 'X'])->assertStatus(405);
        $this->delete("/admin/testimoni/{$testimonial->id}")->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_forgot_and_reset_password_flow(): void
    {
        $resetTarget = User::create([
            'name' => 'Reset User',
            'email' => 'reset@bluebird.test',
            'password' => Hash::make('oldpassword123'),
            'role' => 'user',
        ]);

        $this->post('/lupa-password', [
            'name' => 'Salah Nama',
            'email' => $resetTarget->email,
        ])->assertSessionHasErrors('email');

        $verifyResponse = $this->post('/lupa-password', [
            'name' => 'reset user',
            'email' => $resetTarget->email,
        ]);
        $verifyResponse->assertRedirect();
        $resetLocation = $verifyResponse->headers->get('Location');
        $this->assertStringContainsString('/reset-password/', (string) $resetLocation);

        $token = basename((string) parse_url((string) $resetLocation, PHP_URL_PATH));
        $this->get($resetLocation)->assertStatus(200);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $resetTarget->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => $resetTarget->email,
            'password' => 'newpassword123',
        ])->assertRedirect(route('dashboard'));

        // Existing Pelamar account can activate Pengemudi role using an accepted NIP
        $applicant = Applicant::create([
            'nama' => 'Reset User',
            'nomor_hp' => '081255554444',
            'umur' => 29,
            'domisili' => 'Depok',
            'status' => 'Diterima',
            'nip' => 'BB-DPK-0099',
        ]);

        $this->post('/dashboard/aktivasi-pengemudi', [
            'nip' => 'BB-SALAH',
        ])->assertSessionHasErrors('nip');

        $this->post('/dashboard/aktivasi-pengemudi', [
            'nip' => 'bb-dpk-0099',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'id' => $resetTarget->id,
            'role' => 'pengemudi',
            'nip' => 'BB-DPK-0099',
        ]);

        // Legacy driver (never applied via web) can register once admin adds their NIP
        $this->post('/logout');
        $admin = $this->createAdmin();
        $this->actingAs($admin)
            ->get('/admin/pengemudi')
            ->assertStatus(200);
        $this->actingAs($admin)
            ->post('/admin/pengemudi', [
                'nip' => 'BB-LAMA-777',
                'nama' => 'Pak Joko',
            ])
            ->assertRedirect(route('admin.drivers.index'));

        $this->post('/logout');
        $this->post('/register', [
            'name' => 'Pak Joko',
            'email' => 'joko.lama@bluebird.test',
            'role' => 'pengemudi',
            'nip' => 'bb-lama-777',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'joko.lama@bluebird.test',
            'role' => 'pengemudi',
            'nip' => 'BB-LAMA-777',
        ]);
    }
}
