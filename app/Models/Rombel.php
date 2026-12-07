<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    protected $fillable = [
        'user_id',
        'nama_rombel',
    ];

    // Rombel dimiliki oleh satu guru
    public function guru()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Satu rombel punya banyak siswa
    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    // Satu rombel punya banyak materi
    public function materis()
    {
        return $this->hasMany(Materi::class);
    }

    // Satu rombel punya banyak kuis (rombel asal kuis dibuat)
    public function kuis()
    {
        return $this->hasMany(Kuis::class);
    }

    // Satu rombel bisa menerima banyak pembagian kuis
    public function kuisShares()
    {
        return $this->hasMany(KuisShare::class);
    }

    // Menyusun rekap nilai: satu baris untuk setiap murid pada setiap kuis yang dibagikan ke rombel ini.
    // Hanya memakai data asli dari database, nilai kosong jika murid belum mengerjakan.
    public function rekap()
    {
        $siswas = $this->siswas()->orderBy('nama_siswa')->get();
        $shares = $this->kuisShares()->with('kuis')->orderBy('id')->get();

        // Mengambil semua pengerjaan sekaligus lalu dikelompokkan per murid dan pembagian
        $pengerjaans = PengerjaanKuis::whereIn('kuis_share_id', $shares->pluck('id'))->get();

        $baris = collect();

        foreach ($siswas as $siswa) {
            // Murid yang belum ada pembagian kuis tetap tampil satu baris
            if ($shares->isEmpty()) {
                $baris->push([
                    'siswa_id' => $siswa->id, 'nama' => $siswa->nama_siswa, 'nis' => $siswa->nis,
                    'kuis' => '-', 'nilai' => null, 'pelanggaran' => 0, 'status' => 'Belum ada kuis',
                ]);
                continue;
            }

            foreach ($shares as $share) {
                $p = $pengerjaans->where('kuis_share_id', $share->id)->where('user_id', $siswa->user_id)->first();

                $status = 'Belum mengerjakan';
                if ($p && $p->selesai_at) {
                    $status = 'Selesai';
                } elseif ($p) {
                    $status = 'Sedang mengerjakan';
                }

                $baris->push([
                    'siswa_id' => $siswa->id,
                    'nama' => $siswa->nama_siswa,
                    'nis' => $siswa->nis,
                    'kuis' => $share->kuis->judul . ($share->aktif ? '' : ' (nonaktif)'),
                    'nilai' => $p ? $p->nilai : null,
                    'pelanggaran' => $p ? $p->jumlah_pelanggaran : 0,
                    'status' => $status,
                ]);
            }
        }

        return $baris;
    }

    // Riwayat pelanggaran semua murid pada rombel ini (paling baru di atas)
    public function riwayatPelanggaran()
    {
        $shareIds = $this->kuisShares()->pluck('id');

        return Pelanggaran::with(['pengerjaan.murid', 'pengerjaan.share.kuis'])
            ->whereHas('pengerjaan', function ($q) use ($shareIds) {
                $q->whereIn('kuis_share_id', $shareIds);
            })
            ->orderByDesc('created_at')
            ->get();
    }
}
