<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'nomor_hp',
        'umur',
        'domisili',
        'email',
        'alamat',
        'catatan',
        'status',
        'nip',
        'jadwal_interview',
    ];

    protected $casts = [
        'jadwal_interview' => 'datetime',
    ];
}