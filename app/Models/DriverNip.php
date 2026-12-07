<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverNip extends Model
{
    protected $fillable = [
        'nip',
        'nama',
        'applicant_id',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}
