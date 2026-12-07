<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    protected $table = 'kuis';

    protected $fillable = [
        'user_id',
        'rombel_id',
        'judul',
        'durasi',
        'catatan',
        'jenis',
        'kuis_asal_id',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }

    public function soals()
    {
        return $this->hasMany(Soal::class);
    }

    public function shares()
    {
        return $this->hasMany(KuisShare::class);
    }

    // Mengambil kuis biasa yang menjadi acuan remedial.
    public function kuisAsal()
    {
        return $this->belongsTo(Kuis::class, 'kuis_asal_id');
    }

    // Mengambil semua kuis remedial dari kuis ini.
    public function kuisRemedial()
    {
        return $this->hasMany(Kuis::class, 'kuis_asal_id');
    }
}
