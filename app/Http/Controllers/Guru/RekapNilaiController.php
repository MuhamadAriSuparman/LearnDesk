<?php

namespace App\Http\Controllers\Guru;

use App\Exports\RekapNilaiExport;
use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\PengerjaanKuis;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class RekapNilaiController extends Controller
{
    // Mengambil rombel milik guru yang login
    private function rombelGuru($id)
    {
        return Rombel::where('user_id', Auth::id())
            ->findOrFail($id);
    }

    // Daftar rombel milik guru
    public function index(Request $request)
    {
        $rombels = Rombel::where('user_id', $request->user()->getAuthIdentifier())
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('nama_rombel', 'like', '%' . $request->q . '%');
            })
            ->orderBy('nama_rombel')
            ->get();

        return view('guru.rekap-nilai', compact('rombels'));
    }

    // Daftar murid dan grafik rata-rata nilai dalam satu rombel
    public function show($id)
    {
        $rombel = $this->rombelGuru($id);

        $siswas = Siswa::with('user')
            ->where('rombel_id', $rombel->id)
            ->orderBy('nama_siswa')
            ->get();

        // Mengambil akun murid dalam rombel
        $userIds = $rombel->siswas()
            ->whereNotNull('user_id')
            ->pluck('user_id');

        // Mengambil kuis yang dibagikan ke rombel
        $shares = $rombel->kuisShares()
            ->with('kuis')
            ->get();

        // Menghitung rata-rata nilai setiap kuis
        $rataRataKuis = $shares->map(function ($share) use ($userIds) {

            $nilai = PengerjaanKuis::where('kuis_share_id', $share->id)
                ->whereIn('user_id', $userIds)
                ->whereNotNull('selesai_at')
                ->whereNotNull('nilai')
                ->pluck('nilai');

            return [
                'judul' => $share->kuis->judul ?? 'Kuis',
                'rata_rata' => $nilai->isNotEmpty()
                    ? round($nilai->avg(), 2)
                    : null,
            ];
        });

        return view('guru.detail-rekap-nilai', compact(
            'rombel',
            'siswas',
            'rataRataKuis'
        ));
    }

    // Data lengkap nilai dan pelanggaran satu rombel
    public function lengkap($id)
    {
        $rombel = $this->rombelGuru($id);

        $rekap = $rombel->rekap();

        $pelanggarans = $rombel->riwayatPelanggaran();

        return view('guru.data-lengkap-nilai', compact(
            'rombel',
            'rekap',
            'pelanggarans'
        ));
    }

    // Export rekap nilai ke Excel
    public function export($id)
    {
        $rombel = $this->rombelGuru($id);

        $namaFile = 'Rekap Nilai ' . $rombel->nama_rombel . '.xlsx';

        return Excel::download(new RekapNilaiExport($rombel), $namaFile);
    }

    // Mengirim notifikasi pengingat ke murid
    public function notif(Request $request, $id, $siswaId)
    {
        $rombel = $this->rombelGuru($id);

        $siswa = Siswa::where('rombel_id', $rombel->id)
            ->findOrFail($siswaId);

        if (!$siswa->user_id) {
            return back()->with('error', 'Murid ini belum punya akun.');
        }

        Notifikasi::create([
            'user_id' => $siswa->user_id,
            'pesan' => 'Pengingat dari guru: segera kerjakan kuis dan periksa materi rombel ' . $rombel->nama_rombel . '.',
        ]);

        return back()->with(
            'success',
            'Notifikasi terkirim ke ' . $siswa->nama_siswa . '.'
        );
    }
}
