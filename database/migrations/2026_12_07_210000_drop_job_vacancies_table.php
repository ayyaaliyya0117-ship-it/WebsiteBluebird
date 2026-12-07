<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('job_vacancies');
    }

    public function down(): void
    {
        // Tabel job_vacancies sudah tidak dipakai aplikasi, jadi tidak dibuat ulang.
    }
};
