<?php

namespace Tests\Feature;

use App\Models\Kuis;
use App\Models\KuisShare;
use App\Models\Materi;
use App\Models\PengerjaanKuis;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Soal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

// Pengujian fitur utama LearnDesk: login, hak akses, rombel, import, kuis, share, pengerjaan, export
class LearnDeskTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Fungsi bantu ----------

    private function buatUser($role, $username = null)
    {
        $username = $username ?: $role . rand(1000, 9999);

        return User::create([
            'name' => ucfirst($username),
            'username' => $username,
            'email' => $username . '@learndesk.test',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    private function buatMurid($rombel, $username)
    {
        $murid = $this->buatUser('murid', $username);
        Siswa::create(['rombel_id' => $rombel->id, 'user_id' => $murid->id, 'nama_siswa' => $murid->name, 'nis' => $username]);

        return $murid;
    }

    // Membuat file Excel sementara dari array baris
    private function fileExcel($baris, $nama = 'data.xlsx')
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->fromArray($baris, null, 'A1');
        $path = tempnam(sys_get_temp_dir(), 'xls');
        (new Xlsx($spreadsheet))->save($path);

        return new UploadedFile($path, $nama, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    // Satu kuis lengkap (3 soal) milik guru
    private function buatKuis($guru, $rombel)
    {
        $kuis = Kuis::create(['user_id' => $guru->id, 'rombel_id' => $rombel->id, 'judul' => 'Tense', 'durasi' => 15]);
        Soal::create(['kuis_id' => $kuis->id, 'tipe' => 'pg', 'pertanyaan' => 'She ___ home', 'opsi_a' => 'go', 'opsi_b' => 'goes', 'kunci' => 'b']);
        Soal::create(['kuis_id' => $kuis->id, 'tipe' => 'isian', 'pertanyaan' => 'He ___ (play)', 'kunci' => 'plays|play']);
        Soal::create(['kuis_id' => $kuis->id, 'tipe' => 'benar_salah', 'bacaan' => 'Teks', 'pertanyaan' => 'Pernyataan', 'kunci' => 'salah']);

        return $kuis;
    }

    // ---------- Login dan hak akses ----------

    public function test_login_setiap_role_diarahkan_ke_halaman_masing_masing()
    {
        foreach (['admin' => 'admin.dashboard', 'guru' => 'guru.dashboard', 'murid' => 'murid.kuis'] as $role => $rute) {
            $this->buatUser($role, 'user_' . $role);

            $this->post('/login', ['username' => 'user_' . $role, 'password' => 'password'])
                ->assertRedirect(route($rute));

            auth()->logout();
        }
    }

    public function test_login_gagal_jika_password_salah()
    {
        $this->buatUser('guru', 'guru1');

        $this->from('/login')->post('/login', ['username' => 'guru1', 'password' => 'salah'])
            ->assertRedirect('/login')->assertSessionHasErrors('username');
    }

    public function test_register_membuat_akun_murid()
    {
        $this->post('/register', ['name' => 'Budi', 'username' => 'budi', 'password' => 'rahasia1'])
            ->assertRedirect(route('murid.kuis'));

        $this->assertDatabaseHas('users', ['username' => 'budi', 'role' => 'murid']);
        $this->assertAuthenticated();
    }

    public function test_belum_login_diarahkan_ke_login_dan_role_dibatasi()
    {
        $this->get(route('guru.dashboard'))->assertRedirect(route('login'));

        $murid = $this->buatUser('murid', 'm1');
        $this->actingAs($murid)->get(route('guru.dashboard'))->assertRedirect(route('murid.kuis'));
        $this->actingAs($murid)->get(route('admin.dashboard'))->assertRedirect(route('murid.kuis'));

        $guru = $this->buatUser('guru', 'g1');
        $this->actingAs($guru)->get(route('murid.kuis'))->assertRedirect(route('guru.dashboard'));
        $this->actingAs($guru)->get(route('admin.users.index'))->assertRedirect(route('guru.dashboard'));

        $admin = $this->buatUser('admin', 'a1');
        $this->actingAs($admin)->get(route('guru.rekap-nilai'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_semua_halaman_utama_bisa_dibuka()
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk()->assertSee('images/login-illustration.jpg');
        $this->get('/register')->assertOk();

        $guru = $this->buatUser('guru', 'g2');
        $rombel = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'PPLG XI-1']);
        $murid = $this->buatMurid($rombel, 'm2');
        $kuis = $this->buatKuis($guru, $rombel);

        foreach (['guru.dashboard', 'guru.rekap-nilai', 'guru.import-murid', 'guru.materi', 'guru.materi.create', 'guru.kuis'] as $rute) {
            $this->actingAs($guru)->get(route($rute))->assertOk();
        }
        $this->actingAs($guru)->get(route('guru.detail-rekap-nilai', $rombel->id))->assertOk()->assertSee($murid->name);
        $this->actingAs($guru)->get(route('guru.data-lengkap-nilai', $rombel->id))->assertOk();
        $this->actingAs($guru)->get(route('guru.kuis.upload', $rombel->id))->assertOk();

        $admin = $this->buatUser('admin', 'a2');
        foreach (['admin.dashboard', 'admin.users.index', 'admin.users.create'] as $rute) {
            $this->actingAs($admin)->get(route($rute))->assertOk();
        }

        foreach (['murid.dashboard', 'murid.kuis'] as $rute) {
            $this->actingAs($murid)->get(route($rute))->assertOk();
        }
    }

    // ---------- Rombel dan import murid ----------

    public function test_guru_menambah_rombel_dan_diarahkan_ke_rekap_nilai()
    {
        $guru = $this->buatUser('guru', 'g3');

        $this->actingAs($guru)->post(route('guru.rombels.store'), ['nama_rombel' => 'PPLG XI-3'])
            ->assertRedirect(route('guru.rekap-nilai'));

        $this->assertDatabaseHas('rombels', ['user_id' => $guru->id, 'nama_rombel' => 'PPLG XI-3']);

        // Rombel baru langsung tampil di Rekap Nilai dan halaman Kuis
        $this->actingAs($guru)->get(route('guru.rekap-nilai'))->assertSee('PPLG XI-3');
        $this->actingAs($guru)->get(route('guru.kuis'))->assertSee('PPLG XI-3');

        // Nama sama tidak membuat data dobel
        $this->actingAs($guru)->post(route('guru.rombels.store'), ['nama_rombel' => 'PPLG XI-3']);
        $this->assertEquals(1, Rombel::count());
    }

    public function test_nama_rombel_wajib_diisi()
    {
        $guru = $this->buatUser('guru', 'g4');

        $this->actingAs($guru)->post(route('guru.rombels.store'), ['nama_rombel' => ''])
            ->assertSessionHasErrors('nama_rombel');
    }

    public function test_import_murid_dari_excel_membuat_akun_dan_siswa_tanpa_dobel()
    {
        $guru = $this->buatUser('guru', 'g5');

        $file = $this->fileExcel([['nama', 'nis'], ['Ani', '1001'], ['Budi', '1002'], ['', ''], ['Tanpa NIS', '']]);

        $this->actingAs($guru)->post(route('guru.rombels.store'), ['nama_rombel' => 'PPLG XI-1', 'file' => $file])
            ->assertRedirect(route('guru.rekap-nilai'))
            ->assertSessionHas('galat_import');

        $rombel = Rombel::first();
        $this->assertEquals(2, Siswa::where('rombel_id', $rombel->id)->count());
        $this->assertDatabaseHas('users', ['username' => '1001', 'role' => 'murid']);
        $this->assertCount(1, session('galat_import'));

        // Impor ulang file yang sama tidak menggandakan data
        $file2 = $this->fileExcel([['nama', 'nis'], ['Ani', '1001'], ['Budi', '1002']]);
        $this->actingAs($guru)->post(route('guru.rombels.store'), ['nama_rombel' => 'PPLG XI-1', 'file' => $file2]);
        $this->assertEquals(2, Siswa::count());
        $this->assertEquals(2, User::where('role', 'murid')->count());

        // Murid hasil impor bisa login memakai NIS
        auth()->logout();
        $this->post('/login', ['username' => '1001', 'password' => '1001'])->assertRedirect(route('murid.kuis'));
    }

    public function test_import_menolak_file_bukan_excel()
    {
        $guru = $this->buatUser('guru', 'g6');

        $this->actingAs($guru)->post(route('guru.rombels.store'), [
            'nama_rombel' => 'X', 'file' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('file');
    }

    public function test_guru_tidak_bisa_melihat_atau_menghapus_rombel_guru_lain()
    {
        $guru1 = $this->buatUser('guru', 'g7');
        $guru2 = $this->buatUser('guru', 'g8');
        $rombel = Rombel::create(['user_id' => $guru1->id, 'nama_rombel' => 'Milik Guru 1']);

        $this->actingAs($guru2)->get(route('guru.detail-rekap-nilai', $rombel->id))->assertNotFound();
        $this->actingAs($guru2)->get(route('guru.rekap-nilai.export', $rombel->id))->assertNotFound();
        $this->actingAs($guru2)->delete(route('guru.rombels.destroy', $rombel->id))->assertNotFound();
        $this->assertEquals(1, Rombel::count());

        $this->actingAs($guru1)->delete(route('guru.rombels.destroy', $rombel->id))->assertRedirect(route('guru.rekap-nilai'));
        $this->assertEquals(0, Rombel::count());
    }

    // ---------- Materi ----------

    public function test_crud_materi_dan_akses_file_hanya_untuk_rombel_tujuan()
    {
        Storage::fake('local');

        $guru = $this->buatUser('guru', 'g9');
        $rombel1 = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'A']);
        $rombel2 = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'B']);
        $murid1 = $this->buatMurid($rombel1, 'mm1');
        $murid2 = $this->buatMurid($rombel2, 'mm2');

        $this->actingAs($guru)->post(route('guru.materi.store'), [
            'judul' => 'Present Tense', 'semester' => 'Semester 1', 'rombel_id' => $rombel1->id,
            'file' => UploadedFile::fake()->create('materi.pdf', 50, 'application/pdf'),
        ])->assertRedirect(route('guru.materi'));

        $materi = Materi::first();
        Storage::disk('local')->assertExists($materi->file);

        // Murid rombel A bisa lihat dan unduh, murid rombel B tidak
        $this->actingAs($murid1)->get(route('murid.materi.show', $materi->id))->assertOk();
        $this->actingAs($murid1)->get(route('materi.file', $materi->id))->assertOk();
        $this->actingAs($murid2)->get(route('murid.materi.show', $materi->id))->assertNotFound();
        $this->actingAs($murid2)->get(route('materi.file', $materi->id))->assertNotFound();

        // Edit, lalu hapus
        $this->actingAs($guru)->put(route('guru.materi.update', $materi->id), [
            'judul' => 'Judul Baru', 'semester' => 'Semester 2', 'rombel_id' => $rombel1->id,
        ])->assertRedirect(route('guru.materi'));
        $this->assertDatabaseHas('materis', ['judul' => 'Judul Baru']);

        $this->actingAs($guru)->delete(route('guru.materi.destroy', $materi->id));
        $this->assertEquals(0, Materi::count());
    }

    // ---------- Kuis dan Share ----------

    public function test_upload_kuis_dari_excel_menyimpan_kuis_dan_soal()
    {
        $guru = $this->buatUser('guru', 'g10');
        $rombel = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'A']);

        $file = $this->fileExcel([
            ['tipe', 'bacaan', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci'],
            ['pg', '', 'Soal 1', 'a', 'b', 'c', 'd', 'B'],
            ['isian', '', 'Soal 2', '', '', '', '', 'jawab'],
            ['benar_salah', 'Bacaan', 'Soal 3', '', '', '', '', 'benar'],
        ]);

        $this->actingAs($guru)->post(route('guru.kuis.store'), [
            'rombel_id' => $rombel->id, 'judul' => 'Kuis 1', 'durasi' => 10, 'catatan' => 'Semangat', 'file' => $file,
        ])->assertRedirect(route('guru.kuis.upload', $rombel->id));

        $this->assertEquals(1, Kuis::count());
        $this->assertEquals(3, Soal::count());
        $this->assertDatabaseHas('soals', ['tipe' => 'pg', 'kunci' => 'b']);
    }

    public function test_upload_kuis_dengan_soal_salah_tidak_menyimpan_apa_pun()
    {
        $guru = $this->buatUser('guru', 'g11');
        $rombel = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'A']);

        $file = $this->fileExcel([
            ['tipe', 'bacaan', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'kunci'],
            ['pg', '', 'Soal 1', 'a', 'b', '', '', 'b'],
            ['pg', '', 'Soal 2', 'a', 'b', '', '', 'z'],
        ]);

        $this->actingAs($guru)->post(route('guru.kuis.store'), [
            'rombel_id' => $rombel->id, 'judul' => 'Kuis', 'durasi' => 10, 'file' => $file,
        ])->assertSessionHas('galat_soal');

        $this->assertEquals(0, Kuis::count());
        $this->assertEquals(0, Soal::count());
    }

    public function test_share_kuis_selalu_menghasilkan_token_baru_dan_unik()
    {
        $guru = $this->buatUser('guru', 'g12');
        $r1 = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'XI-1']);
        $r2 = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'XI-2']);
        $kuis = $this->buatKuis($guru, $r1);

        // Satu kuis ke dua rombel, lalu ke rombel pertama lagi
        foreach ([$r1, $r2, $r1] as $r) {
            $this->actingAs($guru)->post(route('guru.kuis.share'), ['kuis_id' => $kuis->id, 'rombel_id' => $r->id])
                ->assertSessionHas('link_baru');
        }

        $shares = KuisShare::orderBy('id')->get();
        $this->assertCount(3, $shares);
        $this->assertCount(3, $shares->pluck('token')->unique());
        $this->assertEquals([$r1->id, $r2->id, $r1->id], $shares->pluck('rombel_id')->all());
        $this->assertGreaterThanOrEqual(40, strlen($shares[0]->token));

        // Link lama tetap mengarah ke pembagian lama
        $this->assertEquals($shares[0]->id, KuisShare::where('token', $shares[0]->token)->first()->id);
    }

    public function test_guru_tidak_bisa_share_kuis_atau_rombel_milik_guru_lain()
    {
        $guru1 = $this->buatUser('guru', 'g13');
        $guru2 = $this->buatUser('guru', 'g14');
        $r1 = Rombel::create(['user_id' => $guru1->id, 'nama_rombel' => 'A']);
        $kuis = $this->buatKuis($guru1, $r1);

        $this->actingAs($guru2)->post(route('guru.kuis.share'), ['kuis_id' => $kuis->id, 'rombel_id' => $r1->id])
            ->assertSessionHasErrors();
        $this->assertEquals(0, KuisShare::count());
    }

    // ---------- Akses murid ke link kuis ----------

    private function siapkanShare()
    {
        $guru = $this->buatUser('guru', 'gg');
        $rombelA = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'A']);
        $rombelB = Rombel::create(['user_id' => $guru->id, 'nama_rombel' => 'B']);
        $muridA = $this->buatMurid($rombelA, 'ma');
        $muridB = $this->buatMurid($rombelB, 'mb');
        $kuis = $this->buatKuis($guru, $rombelA);
        $share = KuisShare::create(['kuis_id' => $kuis->id, 'rombel_id' => $rombelA->id, 'token' => 'tokenrahasia123', 'aktif' => true]);

        return compact('guru', 'rombelA', 'rombelB', 'muridA', 'muridB', 'kuis', 'share');
    }

    public function test_murid_belum_login_diarahkan_ke_login_lalu_kembali_ke_link()
    {
        $d = $this->siapkanShare();
        $link = route('murid.kuis.pengerjaan', $d['share']->token);

        $this->get($link)->assertRedirect(route('login'));

        $this->post('/login', ['username' => 'ma', 'password' => 'password'])->assertRedirect($link);
    }

    public function test_murid_rombel_sesuai_bisa_buka_dan_rombel_lain_ditolak()
    {
        $d = $this->siapkanShare();
        $link = route('murid.kuis.pengerjaan', $d['share']->token);

        $this->actingAs($d['muridA'])->get($link)->assertOk()->assertSee('Mulai Kuis');

        $this->actingAs($d['muridB'])->get($link)->assertRedirect(route('murid.kuis'));
        $this->actingAs($d['muridB'])->post(route('murid.kuis.mulai', $d['share']->token))->assertStatus(403);
        $this->assertEquals(0, PengerjaanKuis::count());
    }

    public function test_token_tidak_valid_dan_pembagian_nonaktif_ditolak()
    {
        $d = $this->siapkanShare();

        $this->actingAs($d['muridA'])->get(route('murid.kuis.pengerjaan', 'tokensalah'))
            ->assertRedirect(route('murid.kuis'))->assertSessionHas('error');

        $d['share']->update(['aktif' => false]);

        $this->actingAs($d['muridA'])->get(route('murid.kuis.pengerjaan', $d['share']->token))
            ->assertRedirect(route('murid.kuis'))->assertSessionHas('error');
        $this->actingAs($d['muridA'])->post(route('murid.kuis.mulai', $d['share']->token))->assertStatus(403);
    }

    // ---------- Pengerjaan, pelanggaran, penilaian ----------

    public function test_mulai_kuis_tidak_mengirim_kunci_jawaban()
    {
        $d = $this->siapkanShare();

        $res = $this->actingAs($d['muridA'])->postJson(route('murid.kuis.mulai', $d['share']->token))->assertOk();

        $res->assertJsonCount(3, 'soals');
        $this->assertStringNotContainsString('kunci', $res->getContent());
        $this->assertEquals(1, PengerjaanKuis::count());
    }

    public function test_pelanggaran_dicatat_dan_trigger_menambah_jumlah()
    {
        $d = $this->siapkanShare();
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.mulai', $d['share']->token));

        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.pelanggaran', $d['share']->token), ['jenis' => 'keluar_fullscreen'])->assertOk();
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.pelanggaran', $d['share']->token), ['jenis' => 'pindah_tab'])->assertOk();
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.pelanggaran', $d['share']->token), ['jenis' => 'aneh'])->assertStatus(422);

        $this->assertDatabaseCount('pelanggarans', 2);
        // jumlah_pelanggaran diisi oleh TRIGGER database, bukan oleh kode PHP
        $this->assertEquals(2, PengerjaanKuis::first()->jumlah_pelanggaran);
    }

    public function test_kumpul_kuis_menilai_dan_menyimpan_jawaban_lalu_tidak_bisa_diulang()
    {
        $d = $this->siapkanShare();
        $soals = $d['kuis']->soals()->orderBy('id')->get();

        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.mulai', $d['share']->token));

        // Soal 1 benar, soal 2 benar (huruf besar dan spasi), soal 3 salah
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.selesai', $d['share']->token), [
            'jawaban' => [$soals[0]->id => 'b', $soals[1]->id => ' PLAYS ', $soals[2]->id => 'benar'],
        ])->assertOk();

        $p = PengerjaanKuis::first();
        $this->assertEquals(67, $p->nilai);
        $this->assertNotNull($p->selesai_at);
        $this->assertDatabaseCount('jawaban_murids', 3);
        $this->assertEquals(2, $p->jawabans()->where('benar', true)->count());

        // Tidak bisa mengumpulkan atau memulai lagi
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.selesai', $d['share']->token), ['jawaban' => []])->assertStatus(409);
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.mulai', $d['share']->token))->assertStatus(409);
        $this->assertDatabaseCount('jawaban_murids', 3);
    }

    public function test_kuis_tanpa_jawaban_bernilai_nol()
    {
        $d = $this->siapkanShare();
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.mulai', $d['share']->token));
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.selesai', $d['share']->token), [])->assertOk();

        $this->assertEquals(0, PengerjaanKuis::first()->nilai);
    }

    // ---------- Rekap, export, notifikasi ----------

    public function test_rekap_nilai_menampilkan_data_asli_dan_export_excel_berjalan()
    {
        $d = $this->siapkanShare();
        $soals = $d['kuis']->soals()->orderBy('id')->get();

        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.mulai', $d['share']->token));
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.pelanggaran', $d['share']->token), ['jenis' => 'pindah_tab']);
        $this->actingAs($d['muridA'])->postJson(route('murid.kuis.selesai', $d['share']->token), [
            'jawaban' => [$soals[0]->id => 'b', $soals[1]->id => 'plays', $soals[2]->id => 'salah'],
        ]);

        $rekap = $d['rombelA']->rekap();
        $this->assertCount(1, $rekap);
        $this->assertEquals(100, $rekap[0]['nilai']);
        $this->assertEquals(1, $rekap[0]['pelanggaran']);

        $this->actingAs($d['guru'])->get(route('guru.data-lengkap-nilai', $d['rombelA']->id))
            ->assertOk()->assertSee('Pindah tab');

        $res = $this->actingAs($d['guru'])->get(route('guru.rekap-nilai.export', $d['rombelA']->id));
        $res->assertOk();
        $this->assertStringContainsString('spreadsheetml', $res->headers->get('content-type'));

        // Isi file Excel diperiksa: judul kolom dan nilai asli dari database
        $bin = \Maatwebsite\Excel\Facades\Excel::raw(new \App\Exports\RekapNilaiExport($d['rombelA']), \Maatwebsite\Excel\Excel::XLSX);
        $path = tempnam(sys_get_temp_dir(), 'xl');
        file_put_contents($path, $bin);
        $baris = \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet()->toArray();
        $this->assertEquals(['No', 'Nama Murid', 'NIS', 'Kuis', 'Nilai', 'Jumlah Pelanggaran', 'Status'], $baris[0]);
        $this->assertEquals('100', $baris[1][4]);
        $this->assertEquals('1', $baris[1][5]);
    }

    public function test_notif_guru_muncul_di_halaman_kuis_murid()
    {
        $d = $this->siapkanShare();
        $siswa = Siswa::where('user_id', $d['muridA']->id)->first();

        $this->actingAs($d['guru'])->post(route('guru.rekap-nilai.notif', [$d['rombelA']->id, $siswa->id]))->assertSessionHas('success');

        $this->actingAs($d['muridA'])->get(route('murid.kuis'))->assertSee('Pengingat dari guru');
        $this->assertEquals(1, \App\Models\Notifikasi::where('dibaca', true)->count());
    }

    // ---------- Admin ----------

    public function test_admin_crud_pengguna_dengan_filter_dan_urutan()
    {
        $admin = $this->buatUser('admin', 'adm');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Guru Baru', 'username' => 'gurubaru', 'role' => 'guru', 'password' => 'abcdef',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('username', 'gurubaru')->first();
        $this->assertNotNull($user);

        $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'gurubaru', 'role' => 'guru']))
            ->assertSee('Guru Baru');
        $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'murid']))->assertDontSee('gurubaru');
        $this->actingAs($admin)->get(route('admin.users.index', ['urut' => 'role', 'arah' => 'desc']))->assertOk();

        $this->actingAs($admin)->put(route('admin.users.update', $user->id), [
            'name' => 'Nama Diubah', 'username' => 'gurubaru', 'role' => 'guru',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['name' => 'Nama Diubah']);

        // Username harus unik
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'X', 'username' => 'gurubaru', 'role' => 'murid', 'password' => 'abcdef',
        ])->assertSessionHasErrors('username');

        // Akun sendiri tidak bisa dihapus, akun lain bisa
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin->id))->assertSessionHas('error');
        $this->actingAs($admin)->delete(route('admin.users.destroy', $user->id));
        $this->assertDatabaseMissing('users', ['username' => 'gurubaru']);
    }
}
