<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RombelController extends Controller
{
    // Membuat rombel baru dan mengimpor data murid jika ada file Excel
    public function store(Request $request)
    {
        // Memeriksa data yang dikirim melalui formulir
        $request->validate([
            'nama_rombel' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:xlsx,xls,csv|max:2048',
        ]);

        // Membuat rombel jika belum tersedia
        $rombel = Rombel::firstOrCreate([
            'user_id' => $request->user()->id,
            'nama_rombel' => trim($request->nama_rombel),
        ]);

        // Menyiapkan pesan dan daftar kesalahan impor
        $pesan = 'Rombel berhasil ditambahkan.';
        $galat = [];

        // Memeriksa apakah guru mengunggah file Excel
        if ($request->hasFile('file')) {

            // Menjalankan proses impor data murid
            [$berhasil, $galat] = $this->imporMurid(
                $request->file('file'),
                $rombel
            );

            // Menambahkan jumlah murid yang berhasil diimpor
            $pesan .= " {$berhasil} murid berhasil diimpor.";
        }

        // Kembali ke halaman rekap nilai dengan pesan hasil
        return redirect()->route('guru.rekap-nilai')
            ->with('success', $pesan)
            ->with('galat_import', $galat);
    }

    // Menghapus rombel milik guru
    public function destroy(Request $request, $id)
    {
        // Memastikan rombel yang dihapus merupakan milik guru yang login
        $rombel = Rombel::where('user_id', $request->user()->id)
            ->findOrFail($id);

        // Menghapus data rombel
        $rombel->delete();

        // Kembali ke halaman rekap nilai
        return redirect()->route('guru.rekap-nilai')
            ->with('success', 'Rombel berhasil dihapus.');
    }

    // Mengunduh template Excel untuk daftar murid
    public function template()
    {
        // Membuat template Excel dengan kolom nama dan NIS
        return $this->unduhTemplate('template-data-murid.xlsx', [
            ['nama', 'nis'],
            ['Contoh Nama Murid', '2024999'],
        ]);
    }

    // Mengimpor daftar nama dan NIS murid dari Excel
    private function imporMurid($file, $rombel)
    {
        // Membaca seluruh data dari file Excel
        $baris = $this->bacaExcel($file);

        // Menyiapkan penghitung data berhasil dan daftar kesalahan
        $berhasil = 0;
        $galat = [];

        // Menyimpan NIS yang sudah ditemukan dalam file Excel
        $nisDalamFile = [];

        // Menjalankan proses impor menggunakan transaksi database
        DB::transaction(function () use ($baris, $rombel, &$berhasil, &$galat, &$nisDalamFile) {

            // Membaca data Excel satu per satu
            foreach ($baris as $i => $row) {

                // Mengambil nama dan NIS dari Excel
                $nama = trim((string) ($row[0] ?? ''));
                $nis = trim((string) ($row[1] ?? ''));

                // Melewati baris pertama jika berisi judul kolom
                if ($i == 0 && strtolower($nama) == 'nama') {
                    continue;
                }

                // Melewati baris yang kosong
                if ($nama == '' && $nis == '') {
                    continue;
                }

                // Memeriksa apakah nama dan NIS sudah diisi
                if ($nama == '' || $nis == '') {
                    $galat[] = 'Baris ' . ($i + 1) . ': nama dan NIS wajib diisi.';
                    continue;
                }

                // Memeriksa format NIS
                if (!preg_match('/^[A-Za-z0-9_-]+$/', $nis)) {
                    $galat[] = 'Baris ' . ($i + 1) . ': NIS tidak valid.';
                    continue;
                }

                // Memeriksa apakah NIS muncul lebih dari sekali dalam file
                if (isset($nisDalamFile[$nis])) {
                    $galat[] = 'Baris ' . ($i + 1) . ': NIS tercatat lebih dari sekali dalam file Excel.';
                    continue;
                }

                // Mencatat NIS yang sudah diperiksa
                $nisDalamFile[$nis] = true;

                // Mencari NIS di seluruh kelas
                $siswaLama = Siswa::where('nis', $nis)->first();

                // Memeriksa apakah NIS sudah terdaftar
                if ($siswaLama) {

                    // Menolak NIS yang terdaftar di kelas lain
                    if ($siswaLama->rombel_id != $rombel->id) {
                        $galat[] = 'Baris ' . ($i + 1) . ': NIS sudah terdaftar di kelas lain.';
                        continue;
                    }

                    // Memeriksa apakah nama sesuai dengan data sebelumnya
                    $namaLama = mb_strtolower(trim($siswaLama->nama_siswa));
                    $namaBaru = mb_strtolower($nama);

                    if ($namaLama != $namaBaru) {
                        $galat[] = 'Baris ' . ($i + 1) . ': NIS sudah terdaftar dengan nama yang berbeda.';
                        continue;
                    }

                    // Tidak membuat ulang data yang sudah terdaftar
                    continue;
                }

                // Menyimpan data murid baru tanpa membuat akun pengguna
                Siswa::create([
                    'rombel_id' => $rombel->id,
                    'nama_siswa' => $nama,
                    'nis' => $nis,
                ]);

                // Menambahkan jumlah data yang berhasil diimpor
                $berhasil++;
            }
        });

        // Mengembalikan jumlah data berhasil dan daftar kesalahan
        return [$berhasil, $galat];
    }
}
