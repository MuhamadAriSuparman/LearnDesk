<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $fillable = [
        'pengerjaan_kuis_id',
        'jenis',
    ];

    public function pengerjaan()
    {
        return $this->belongsTo(PengerjaanKuis::class, 'pengerjaan_kuis_id');
    }
}
