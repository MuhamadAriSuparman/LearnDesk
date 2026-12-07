//rombel dan import murid

# Rombel dan Import Murid (Guru)

## 03 — Rombel dan Import Murid (Guru)

| Properti | Nilai |
| --- | --- |
| Start date | [Isi tanggal] |
| End date | [Isi tanggal] |
| Start value | 100 |
| End value | 100 |
| Progress | 100% |
| Priority | High |
| Status | Done |

---

## Objective

Menyediakan fitur bagi Guru untuk membuat rombongan belajar (`rombels`), mengunduh template Excel daftar murid, mengimpor data murid (`siswas`) dari file Excel/CSV secara transaksional, serta menghapus rombel milik sendiri.

## Acceptance Criteria

- [x] Guru dapat membuka halaman import murid (`/guru/import-murid`) dan mengunduh template Excel (`/guru/import-murid/template`) dengan kolom `nama` dan `nis`.
- [x] Guru dapat membuat rombel baru (`POST /guru/import-murid`) dengan atau tanpa melampirkan file Excel/CSV (`xlsx`, `xls`, `csv`, maks 2 MB).
- [x] Proses import membaca baris Excel di dalam `DB::transaction()`, memvalidasi kelengkapan `nama` & `nis` serta format NIS (`^[A-Za-z0-9_-]+$`), dan melaporkan jumlah berhasil serta daftar galat per baris (`galat_import`).
- [x] Guru hanya dapat menghapus rombel miliknya sendiri (`DELETE /guru/rombel/{id}`).

**Out of scope:**

- Pembuatan akun login (`users`) otomatis saat import Excel (murid mendaftarkan akunnya sendiri di `/register` menggunakan NIS yang sudah diimpor).

---

## Table

### Tabel `rombels`

- **Table name:** `rombels`
- **Model:** `App\Models\Rombel` (`app/Models/Rombel.php`)
- **Migration:** `database/migrations/2026_12_03_064152_create_rombels_table.php`
- **Relasi:**
  - `user()` → `BelongsTo` ke `App\Models\User` (`rombels.user_id`)
  - `siswas()` → `HasMany` ke `App\Models\Siswa` (`siswas.rombel_id`)
  - `materis()` → `HasMany` ke `App\Models\Materi` (`materis.rombel_id`)
  - `kuis()` → `HasMany` ke `App\Models\Kuis` (`kuis.rombel_id`)

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | NO | `AUTO_INCREMENT` | Primary key |
| `user_id` | `bigint unsigned` | NO | `-` | Foreign key ke `users.id` (guru pemilik) |
| `nama_rombel` | `varchar(255)` | NO | `-` | Nama rombongan belajar |
| `created_at` | `timestamp` | YES | `NULL` | Waktu pembuatan data |
| `updated_at` | `timestamp` | YES | `NULL` | Waktu pembaruan terakhir |

### Tabel `siswas`

- **Table name:** `siswas`
- **Model:** `App\Models\Siswa` (`app/Models/Siswa.php`)
- **Migration:** `database/migrations/2026_12_03_113617_create_siswas_table.php`, `database/migrations/2026_12_05_062228_add_user_id_to_siswas_table.php`

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | NO | `AUTO_INCREMENT` | Primary key |
| `rombel_id` | `bigint unsigned` | NO | `-` | Foreign key ke `rombels.id` |
| `user_id` | `bigint unsigned` | YES | `NULL` | Foreign key ke `users.id` (terisi saat murid register) |
| `nama_siswa` | `varchar(255)` | NO | `-` | Nama lengkap murid |
| `nis` | `varchar(255)` | NO | `-` | Nomor Induk Siswa |
| `created_at` | `timestamp` | YES | `NULL` | Waktu pembuatan data |
| `updated_at` | `timestamp` | YES | `NULL` | Waktu pembaruan terakhir |

---

## Controller & Route

- **Controller:**
  - `App\Http\Controllers\Guru\RombelController` (`app/Http/Controllers/Guru/RombelController.php`)
- **Middleware terkait:**
  - `App\Http\Middleware\IsLoggedIn` (`IsLoggedIn:guru`)

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `GET\|HEAD` | `/guru/import-murid` | `guru.import-murid` | `web`, `IsLoggedIn:guru` |
| `POST` | `/guru/import-murid` | `guru.rombels.store` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/guru/import-murid/template` | `guru.import-murid.template` | `web`, `IsLoggedIn:guru` |
| `DELETE` | `/guru/rombel/{id}` | `guru.rombels.destroy` | `web`, `IsLoggedIn:guru` |

## Validasi

Pada `RombelController@store`:

- `nama_rombel` : `['required', 'string', 'max:255']`
- `file` : `['nullable', 'file', 'mimes:xlsx,xls,csv', 'max:2048']`

## Hak Akses

- **Guru (`IsLoggedIn:guru`):** Hanya role `guru` yang dapat membuat rombel, mengunduh template, mengimpor murid, dan menghapus rombel miliknya (`where('user_id', $request->user()->id)`).

## View (Blade)

- `resources/views/guru/import-murid.blade.php` — Form tambah rombel, unggah file Excel daftar murid, dan tautan unduh template.

## Flow

1. Guru membuka `/guru/import-murid` (`guru.import-murid`) dan dapat mengunduh `template-data-murid.xlsx` melalui `guru.import-murid.template`.
2. Guru mengisi `nama_rombel` dan (opsional) mengunggah file Excel/CSV, lalu mengirim ke `POST /guru/import-murid` (`guru.rombels.store`).
3. `RombelController@store` membuat atau mengambil rombel dengan `Rombel::firstOrCreate()`.
4. Jika ada file, `imporMurid()` membaca baris Excel, melewati header `nama` dan baris kosong, memvalidasi format NIS, dan menyimpan data ke tabel `siswas` di dalam `DB::transaction()`.
5. Guru diarahkan ke `guru.rekap-nilai` dengan flash `success` dan `galat_import` (jika ada baris yang gagal).

## Example

### Controller (`app/Http/Controllers/Guru/RombelController.php`)

```php
$rombel = Rombel::firstOrCreate([
    'user_id' => $request->user()->id,
    'nama_rombel' => trim($request->nama_rombel),
]);

if ($request->hasFile('file')) {
    [$berhasil, $galat] = $this->imporMurid($request->file('file'), $rombel);
    $pesan .= " {$berhasil} murid berhasil diimpor.";
}
```

## Edge Cases

- **Baris kosong atau header di Excel:** Baris pertama dengan kolom `nama` dan baris yang kedua kolomnya kosong otomatis dilewati.
- **Format NIS tidak valid:** Baris dengan NIS di luar pola `^[A-Za-z0-9_-]+$` dicatat ke array `$galat` tanpa menghentikan proses baris lainnya.
- **Menghapus rombel guru lain:** Query `Rombel::where('user_id', $request->user()->id)->findOrFail($id)` otomatis mengembalikan `404`.

---

## Testing

- [x] Pengujian pembuatan rombel, import murid, dan penghapusan rombel tercakup pada `tests/Feature/LearnDeskTest.php`.

---

## Deployment

- [x] Jalankan `php artisan migrate` untuk tabel `rombels` dan `siswas`.
- [x] Pastikan ekstensi PHP / library pembaca Excel yang digunakan `Controller::bacaExcel()` tersedia.

**Rollback:**

1. Kembalikan `RombelController.php` dan `routes/web.php` ke versi sebelumnya.

## Changelog & Catatan

- [Tanggal]: Inisialisasi dokumentasi engineering Rombel dan Import Murid sesuai implementasi akhir di repository LearnDesk.

## Definition of Done

- [x] `RombelController` dan model `Rombel` & `Siswa` terimplementasi.
- [x] Template Excel dan import murid berjalan sesuai validasi.
- [x] Dokumentasi engineering selaras dengan kode aktual di repository.

//penutup
