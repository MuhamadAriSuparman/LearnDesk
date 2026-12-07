<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Kolom yang boleh diisi massal. role dan username ditambahkan untuk LearnDesk
#[Fillable(['name', 'username', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // password otomatis di-hash saat disimpan
        ];
    }

    // Guru punya banyak rombel
    public function rombels()
    {
        return $this->hasMany(Rombel::class);
    }

    // Murid punya satu data siswa (yang menghubungkannya ke rombel)
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    // Murid punya banyak pengerjaan kuis
    public function pengerjaanKuis()
    {
        return $this->hasMany(PengerjaanKuis::class);
    }

    // Murid punya banyak notifikasi dari guru
    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class);
    }
}
