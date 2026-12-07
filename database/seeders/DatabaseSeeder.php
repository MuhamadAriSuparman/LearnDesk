<?php

namespace Database\Seeders;

use App\Models\Kuis;
use App\Models\Materi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Soal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    // Data dummy untuk demo. Password semua akun: password
    public function run(): void
    {
        DB::transaction(function () {

            // Akun admin
            User::firstOrCreate(['username' => 'admin'], [
                'name' => 'Administrator',
                'email' => 'admin@learndesk.test',
                'password' => 'password',
                'role' => 'admin',
            ]);

            // Akun guru
            $guru = User::firstOrCreate(['username' => 'guru'], [
                'name' => 'Bu Guru Bahasa Inggris',
                'email' => 'guru@learndesk.test',
                'password' => 'password',
                'role' => 'guru',
            ]);

            // Dua rombel milik guru
            $rombel1 = Rombel::firstOrCreate(['user_id' => $guru->id, 'nama_rombel' => 'PPLG XI-1']);
            $rombel2 = Rombel::firstOrCreate(['user_id' => $guru->id, 'nama_rombel' => 'PPLG XI-2']);

            // Murid: username dan password awal = NIS
            $daftarMurid = [
                [$rombel1, 'Muhamad Ari Suparman', '2024001'],
                [$rombel1, 'Muhammad Faisal Firmansyah', '2024002'],
                [$rombel1, 'Dimas Hadi Syandana', '2024003'],
                [$rombel2, 'Siti Nurhaliza', '2024004'],
                [$rombel2, 'Rangga Pratama', '2024005'],
            ];

            foreach ($daftarMurid as [$rombel, $nama, $nis]) {
                $murid = User::firstOrCreate(['username' => $nis], [
                    'name' => $nama,
                    'email' => $nis . '@learndesk.test',
                    'password' => 'password',
                    'role' => 'murid',
                ]);

                Siswa::firstOrCreate(['user_id' => $murid->id], [
                    'rombel_id' => $rombel->id,
                    'nama_siswa' => $nama,
                    'nis' => $nis,
                ]);
            }

            // Satu materi contoh
            Materi::firstOrCreate(['rombel_id' => $rombel1->id, 'judul' => 'Simple Present Tense'], [
                'user_id' => $guru->id,
                'semester' => 'Semester 1',
                'deskripsi' => 'Pengenalan kalimat Simple Present Tense.',
            ]);

            // Satu kuis contoh dengan tiga jenis soal
            $kuis = Kuis::firstOrCreate(['rombel_id' => $rombel1->id, 'judul' => 'Simple Present Tense'], [
                'user_id' => $guru->id,
                'durasi' => 15,
                'catatan' => 'Selamat mengerjakan, semoga mendapatkan hasil yang kalian inginkan',
            ]);

            if ($kuis->soals()->count() == 0) {
                Soal::create([
                    'kuis_id' => $kuis->id, 'tipe' => 'pg',
                    'pertanyaan' => 'She ___ to school every day.',
                    'opsi_a' => 'Go', 'opsi_b' => 'Goes', 'opsi_c' => 'Going', 'opsi_d' => 'Gone',
                    'kunci' => 'b',
                ]);
                Soal::create([
                    'kuis_id' => $kuis->id, 'tipe' => 'isian',
                    'pertanyaan' => 'She ___ (go) to the market every Sunday.',
                    'kunci' => 'goes',
                ]);
                Soal::create([
                    'kuis_id' => $kuis->id, 'tipe' => 'benar_salah',
                    'bacaan' => "Audi is a student at SMP Negeri 1.\nHe wakes up at 5 o'clock every morning.\nHe takes a shower, then he has breakfast with his family. After that, he goes to school by bicycle. He arrives at school at 7 o'clock.",
                    'pertanyaan' => "Andi wakes up at 6 o'clock.",
                    'kunci' => 'salah',
                ]);
            }
        });
    }
}
