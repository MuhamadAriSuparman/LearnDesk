<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'rombel_id',
        'user_id',
        'nama_siswa',
        'nis',
    ];

    // Menghubungkan siswa dengan rombelnya
    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }

    // Menghubungkan siswa dengan akun muridnya
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
