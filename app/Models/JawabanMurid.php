<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanMurid extends Model
{
    protected $fillable = [
        'pengerjaan_kuis_id',
        'soal_id',
        'jawaban',
        'benar',
    ];

    public function pengerjaan()
    {
        return $this->belongsTo(PengerjaanKuis::class, 'pengerjaan_kuis_id');
    }

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }
}
