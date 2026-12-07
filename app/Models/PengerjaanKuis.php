<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengerjaanKuis extends Model
{
    protected $table = 'pengerjaan_kuis';

    protected $fillable = [
        'kuis_share_id',
        'user_id',
        'mulai_at',
        'selesai_at',
        'nilai',
        'jumlah_pelanggaran',
    ];

    protected function casts(): array
    {
        return [
            'mulai_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function share()
    {
        return $this->belongsTo(KuisShare::class, 'kuis_share_id');
    }

    public function murid()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jawabans()
    {
        return $this->hasMany(JawabanMurid::class);
    }

    public function pelanggarans()
    {
        return $this->hasMany(Pelanggaran::class);
    }
}
