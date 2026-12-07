<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'user_id',
        'rombel_id',
        'judul',
        'semester',
        'deskripsi',
        'file',
    ];

    // Materi dimiliki oleh satu guru
    public function guru()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Materi ditujukan untuk satu rombel
    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }
}
