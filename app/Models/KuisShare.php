<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuisShare extends Model
{
    protected $fillable = [
        'kuis_id',
        'rombel_id',
        'token',
        'aktif',
        'dibagikan_at',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'dibagikan_at' => 'datetime',
        ];
    }

    public function kuis()
    {
        return $this->belongsTo(Kuis::class);
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }

    // Satu pembagian dikerjakan oleh banyak murid
    public function pengerjaans()
    {
        return $this->hasMany(PengerjaanKuis::class);
    }
}
