<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\JawabanMurid;
use App\Models\KuisShare;
use App\Models\Materi;
use App\Models\PengerjaanKuis;
use App\Models\Pelanggaran;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MuridController extends Controller
{
    // Mengambil ID rombel milik murid yang login
    private function rombelId()
    {
        $siswa = Auth::user()->siswa;

        return $siswa ? $siswa->rombel_id : null;
    }

    // Memeriksa apakah murid sudah memasukkan link kuis
    private function sudahMasukkanLink($token)
    {
        return session()->has('kuis_link_terbuka.' . $token);
    }

    // Halaman materi milik rombel murid
    public function materi()
    {
        $siswa = Auth::user()->siswa;

        $materis = Materi::where('rombel_id', $this->rombelId())
            ->orderByDesc('created_at')
            ->get();

        return view('murid.dashboard', compact('materis', 'siswa'));
    }

    // Detail materi
    public function materiShow($id)
    {
        $materi = Materi::with('rombel')
            ->where('rombel_id', $this->rombelId())
            ->findOrFail($id);

        return view('murid.detail-materi', compact('materi'));
    }

    // Mengunduh file materi
    public function materiFile($id)
    {
        $materi = Materi::findOrFail($id);
        $user = Auth::user();

        $boleh = ($user->role == 'guru' && $materi->user_id == $user->id)
            || ($user->role == 'murid' && $materi->rombel_id == $this->rombelId());

        abort_unless(
            $boleh && $materi->file && Storage::exists($materi->file),
            404
        );

        return Storage::download(
            $materi->file,
            $materi->judul . '.' . pathinfo($materi->file, PATHINFO_EXTENSION)
        );
    }

    // Halaman daftar kuis murid
    // Halaman daftar kuis murid
    public function kuis()
    {
        $user = Auth::user();
        $userId = $user->getAuthIdentifier();

        // Mengubah status link yang sudah melewati 24 jam
        KuisShare::where('rombel_id', $this->rombelId())
            ->where('aktif', true)
            ->where(function ($query) {
                $query->whereNull('dibagikan_at')
                    ->orWhere(
                        'dibagikan_at',
                        '<=',
                        now('Asia/Jakarta')->subHours(24)
                    );
            })
            ->update(['aktif' => false]);

        // Mengambil kuis yang masih aktif untuk rombel murid
        $shares = KuisShare::with('kuis')
            ->where('rombel_id', $this->rombelId())
            ->where('aktif', true)
            ->orderByDesc('dibagikan_at')
            ->get();

        // Mengambil status pengerjaan murid
        $pengerjaans = PengerjaanKuis::where('user_id', $userId)
            ->whereIn('kuis_share_id', $shares->pluck('id'))
            ->get()
            ->keyBy('kuis_share_id');

        // Mengambil notifikasi yang belum dibaca
        $notifikasis = Notifikasi::where('user_id', $userId)
            ->where('dibaca', false)
            ->orderByDesc('id')
            ->get();

        // Menandai notifikasi sebagai sudah dibaca
        Notifikasi::where('user_id', $userId)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return view('murid.kuis.index', compact(
            'shares',
            'pengerjaans',
            'notifikasis'
        ));
    }

    // Memproses link kuis yang dimasukkan murid
    public function bukaLink(Request $request)
    {
        $request->validate([
            'link_kuis' => 'required|string|max:2048',
        ], [
            'link_kuis.required' => 'Silakan masukkan link kuis dari guru.',
        ]);

        $input = trim($request->link_kuis);

        // Mengambil token dari link lengkap atau token langsung
        $path = parse_url($input, PHP_URL_PATH);

        if ($path === false || $path === null) {
            $token = $input;
        } else {
            $bagian = explode('/', trim($path, '/'));
            $token = rawurldecode(end($bagian));
        }

        // Memeriksa token dan hak akses murid
        [$share, $pesan] = $this->cekAkses($token);

        if ($pesan) {
            return redirect()->route('murid.kuis')
                ->with('error', $pesan);
        }

        // Menyimpan izin akses setelah link berhasil dimasukkan
        session()->put('kuis_link_terbuka.' . $share->token, true);

        // Membuka halaman pengerjaan jika link valid
        return redirect()->route(
            'murid.kuis.pengerjaan',
            $share->token
        );
    }

    // Membuka halaman pengerjaan kuis
    public function tampil($token)
    {
        // Memeriksa apakah murid sudah memasukkan link melalui form
        if (!$this->sudahMasukkanLink($token)) {
            return redirect()->route('murid.kuis')
                ->with('error', 'Masukkan link kuis dari guru terlebih dahulu.');
        }

        [$share, $pesan] = $this->cekAkses($token);

        if ($pesan) {
            return redirect()->route('murid.kuis')
                ->with('error', $pesan);
        }

        $pengerjaan = PengerjaanKuis::where('kuis_share_id', $share->id)
            ->where('user_id', Auth::id())
            ->first();

        $selesai = $pengerjaan && $pengerjaan->selesai_at;

        return view('murid.kuis.pengerjaan-pg', [
            'share' => $share,
            'kuis' => $share->kuis,
            'jumlahSoal' => $share->kuis->soals()->count(),
            'selesai' => $selesai,
        ]);
    }

    // Memulai kuis dan mengirim soal tanpa kunci jawaban
    public function mulai($token)
    {
        // Memastikan murid sudah memasukkan link
        if (!$this->sudahMasukkanLink($token)) {
            return response()->json([
                'pesan' => 'Masukkan link kuis dari guru terlebih dahulu.',
            ], 403);
        }

        [$share, $pesan] = $this->cekAkses($token);

        if ($pesan) {
            return response()->json(['pesan' => $pesan], 403);
        }

        $pengerjaan = PengerjaanKuis::firstOrCreate(
            [
                'kuis_share_id' => $share->id,
                'user_id' => Auth::id(),
            ],
            [
                'mulai_at' => now(),
            ]
        );

        if ($pengerjaan->selesai_at) {
            return response()->json([
                'pesan' => 'Kuis ini sudah kamu kumpulkan.',
            ], 409);
        }

        // Menghitung sisa waktu berdasarkan waktu mulai
        $durasi = (int) $share->kuis->durasi * 60;

        $sisa = max(
            0,
            $durasi - $pengerjaan->mulai_at->diffInSeconds(now(), true)
        );

        // Mengambil soal tanpa mengirim kunci jawaban
        $soals = $share->kuis->soals()
            ->orderBy('id')
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'tipe' => $s->tipe,
                    'bacaan' => $s->bacaan,
                    'pertanyaan' => $s->pertanyaan,
                    'opsi' => [
                        'a' => $s->opsi_a,
                        'b' => $s->opsi_b,
                        'c' => $s->opsi_c,
                        'd' => $s->opsi_d,
                    ],
                ];
            });

        return response()->json([
            'pengerjaan_id' => $pengerjaan->id,
            'sisa_detik' => (int) $sisa,
            'soals' => $soals,
        ]);
    }

   
// Mencatat pelanggaran siswa dan memeriksa batas pelanggaran
public function pelanggaran(Request $request, $token)
{
    // Memastikan murid sudah memasukkan link
    if (!$this->sudahMasukkanLink($token)) {
        return response()->json([
            'pesan' => 'Masukkan link kuis dari guru terlebih dahulu.',
        ], 403);
    }

    [$share, $pesan] = $this->cekAkses($token);

    if ($pesan) {
        return response()->json(['pesan' => $pesan], 403);
    }

    $request->validate([
        'jenis' => 'required|in:keluar_fullscreen,pindah_tab',
    ]);

    // Mengambil pengerjaan kuis milik murid yang belum selesai
    $pengerjaan = PengerjaanKuis::where('kuis_share_id', $share->id)
        ->where('user_id', Auth::id())
        ->whereNull('selesai_at')
        ->first();

    if (!$pengerjaan) {
        return response()->json([
            'pesan' => 'Pengerjaan tidak ditemukan atau sudah selesai.',
        ], 404);
    }

    // Mencatat pelanggaran
    Pelanggaran::create([
        'pengerjaan_kuis_id' => $pengerjaan->id,
        'jenis' => $request->jenis,
    ]);

    // Mengambil jumlah pelanggaran terbaru
    $pengerjaan->refresh();

    // Mengambil batas pelanggaran yang ditentukan guru
    $batasPelanggaran = (int) $share->kuis->batas_pelanggaran;

    // Memeriksa apakah jumlah pelanggaran sudah mencapai batas
    $harusKumpulkan = $pengerjaan->jumlah_pelanggaran >= $batasPelanggaran;

    return response()->json([
        'ok' => true,
        'jumlah' => $pengerjaan->jumlah_pelanggaran,
        'batas' => $batasPelanggaran,
        'harus_kumpulkan' => $harusKumpulkan,
        'pesan' => $harusKumpulkan
            ? 'Batas pelanggaran tercapai. Kuis harus dikumpulkan.'
            : 'Pelanggaran berhasil dicatat.',
    ]);
}


    // Mengumpulkan kuis dan memeriksa jawaban siswa
    public function selesai(Request $request, $token)
    {
        // Memastikan murid sudah memasukkan link
        if (!$this->sudahMasukkanLink($token)) {
            return response()->json([
                'pesan' => 'Masukkan link kuis dari guru terlebih dahulu.',
            ], 403);
        }

        [$share, $pesan] = $this->cekAkses($token);

        if ($pesan) {
            return response()->json(['pesan' => $pesan], 403);
        }

        $request->validate([
            'jawaban' => 'nullable|array',
        ]);

        // Mengambil pengerjaan milik murid yang sedang login
        $pengerjaan = PengerjaanKuis::where('kuis_share_id', $share->id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$pengerjaan) {
            return response()->json([
                'pesan' => 'Kuis belum dimulai.',
            ], 404);
        }

        if ($pengerjaan->selesai_at) {
            return response()->json([
                'pesan' => 'Kuis ini sudah kamu kumpulkan.',
            ], 409);
        }

        $jawabanKiriman = $request->input('jawaban', []);

        // Memeriksa dan menyimpan semua jawaban dalam satu transaksi
        $hasil = DB::transaction(function () use (
            $share,
            $pengerjaan,
            $jawabanKiriman
        ) {
            // Mengunci data pengerjaan agar tidak dikumpulkan dua kali
            $pengerjaan = PengerjaanKuis::where('id', $pengerjaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengerjaan->selesai_at) {
                return null;
            }

            $soals = $share->kuis->soals()
                ->orderBy('id')
                ->get();

            $jumlahBenar = 0;
            $feedback = [];

            foreach ($soals as $soal) {
                // Mengambil jawaban murid
                $jawabanMurid = trim(
                    (string) ($jawabanKiriman[$soal->id] ?? '')
                );

                // Memeriksa jawaban
                $benar = $this->periksaJawaban(
                    $soal,
                    $jawabanMurid
                );

                if ($benar) {
                    $jumlahBenar++;
                }

                // Menyimpan jawaban murid
                JawabanMurid::create([
                    'pengerjaan_kuis_id' => $pengerjaan->id,
                    'soal_id' => $soal->id,
                    'jawaban' => $jawabanMurid,
                    'benar' => $benar,
                ]);

                // Membuat hasil feedback untuk setiap soal
                $feedback[] = [
                    'soal_id' => $soal->id,
                    'jawaban_murid' => $jawabanMurid,
                    'benar' => $benar,
                    'pesan' => $benar
                        ? 'Selamattt! Jawaban kamu benar!'
                        : 'Jawaban kamu salah. Kunci jawaban: ' .
                            $this->tampilanKunci($soal),
                ];
            }

            // Menghitung nilai akhir
            $jumlahSoal = $soals->count();

            $nilai = $jumlahSoal > 0
                ? round(($jumlahBenar / $jumlahSoal) * 100)
                : 0;

            // Menyimpan nilai dan waktu selesai
            $pengerjaan->update([
                'selesai_at' => now(),
                'nilai' => $nilai,
            ]);

            return [
                'feedback' => $feedback,
                'nilai' => $nilai,
                'jumlah_benar' => $jumlahBenar,
                'jumlah_soal' => $jumlahSoal,
            ];
        });

        if ($hasil === null) {
            return response()->json([
                'pesan' => 'Kuis ini sudah kamu kumpulkan.',
            ], 409);
        }

        // Mengirim hasil pemeriksaan kepada halaman siswa
        return response()->json([
            'ok' => true,
            'pesan' => 'Kuis berhasil dikumpulkan.',
            'nilai' => $hasil['nilai'],
            'jumlah_benar' => $hasil['jumlah_benar'],
            'jumlah_soal' => $hasil['jumlah_soal'],
            'feedback' => $hasil['feedback'],
        ]);
    }

    // Memeriksa jawaban murid dengan kunci jawaban
    private function periksaJawaban($soal, $jawaban)
    {
        if ($jawaban == '') {
            return false;
        }

        $jawaban = strtolower(trim($jawaban));
        $kunci = strtolower(trim($soal->kunci));

        // Memeriksa soal isian singkat
        if ($soal->tipe == 'isian') {
            foreach (explode('|', $kunci) as $jawabanBenar) {
                if ($jawaban == strtolower(trim($jawabanBenar))) {
                    return true;
                }
            }

            return false;
        }

        // Memeriksa pilihan ganda dan benar salah
        return $jawaban == $kunci;
    }

    // Mengubah kunci menjadi teks yang mudah dibaca siswa
    private function tampilanKunci($soal)
    {
        $kunci = trim($soal->kunci);

        // Jika pilihan ganda, tampilkan huruf dan isi jawabannya
        if ($soal->tipe == 'pg') {
            $huruf = strtolower($kunci);

            $opsi = [
                'a' => $soal->opsi_a,
                'b' => $soal->opsi_b,
                'c' => $soal->opsi_c,
                'd' => $soal->opsi_d,
            ];

            if (isset($opsi[$huruf])) {
                return strtoupper($huruf) . '. ' . $opsi[$huruf];
            }
        }

        // Jika isian memiliki beberapa kunci, tampilkan semuanya
        if ($soal->tipe == 'isian') {
            return str_replace('|', ' atau ', $kunci);
        }

        return $kunci;
    }

    // Memeriksa akses link kuis
    private function cekAkses($token)
    {
        $share = KuisShare::with('kuis')
            ->where('token', $token)
            ->first();

        if (!$share) {
            return [null, 'Link kuis tidak valid.'];
        }

        // Memeriksa apakah link sudah melewati 24 jam
        if (
            !$share->dibagikan_at ||
            $share->dibagikan_at->copy()->addHours(24)->isPast()
        ) {
            if ($share->aktif) {
                $share->update(['aktif' => false]);
            }

            return [
                null,
                'Link kuis sudah kedaluwarsa karena melewati 24 jam.'
            ];
        }

        // Memeriksa status link
        if (!$share->aktif) {
            return [null, 'Link kuis sudah kedaluwarsa.'];
        }

        if (!$share->kuis) {
            return [null, 'Kuis sudah tidak tersedia.'];
        }

        // Memeriksa rombel murid
        if ($this->rombelId() != $share->rombel_id) {
            return [
                null,
                'Kuis ini bukan untuk rombel kamu, akses ditolak.'
            ];
        }

        return [$share, null];
    }
}
