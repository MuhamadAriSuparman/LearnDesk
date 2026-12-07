<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $fillable = [
        'kuis_id',
        'tipe',
        'bacaan',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'kunci',
    ];

    public function kuis()
    {
        return $this->belongsTo(Kuis::class);
    }
}
