//materi pembelajaran

# Materi Pembelajaran (Guru & Murid)

## 04 — Materi Pembelajaran (Guru & Murid)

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

Menyediakan fitur pengelolaan materi pembelajaran (`materis`) bagi Guru (CRUD materi beserta unggah file) dan akses baca/unduh materi bagi Murid berdasarkan rombel masing-masing.

## Acceptance Criteria

- [x] Guru dapat melihat daftar materi miliknya (`/guru/materi`) dengan filter berdasarkan `rombel_id` dan pengurutan terbaru/terlama.
- [x] Guru dapat menambah materi baru (`POST /guru/materi`) lengkap dengan unggah file materi ke storage `materi`.
- [x] Guru dapat memperbarui materi (`PUT /guru/materi/{id}`) dan mengganti file (file lama otomatis dihapus dari storage).
- [x] Guru dapat menghapus materi (`DELETE /guru/materi/{id}`) beserta file terkait dari storage.
- [x] Murid hanya dapat melihat daftar materi (`/murid/materi`), detail materi (`/murid/materi/{id}`), dan mengunduh file materi (`/materi/{id}/file`) yang ditujukan untuk rombelnya.

**Out of scope:**

- Pratinjau file interaktif di browser (dokumen diunduh melalui `Storage::download()`).

---

## Table

### Tabel `materis`

- **Table name:** `materis`
- **Model:** `App\Models\Materi` (`app/Models/Materi.php`)
- **Migration:** `database/migrations/2026_12_04_000002_create_materis_table.php`
- **Relasi:**
  - `user()` → `BelongsTo` ke `App\Models\User` (`materis.user_id`)
  - `rombel()` → `BelongsTo` ke `App\Models\Rombel` (`materis.rombel_id`)

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | NO | `AUTO_INCREMENT` | Primary key |
| `user_id` | `bigint unsigned` | NO | `-` | Foreign key ke `users.id` (guru pemilik) |
| `rombel_id` | `bigint unsigned` | NO | `-` | Foreign key ke `rombels.id` (rombel tujuan) |
| `judul` | `varchar(255)` | NO | `-` | Judul materi |
| `semester` | `varchar(255)` | NO | `-` | Semester materi |
| `deskripsi` | `text` | YES | `NULL` | Deskripsi materi |
| `file` | `varchar(255)` | YES | `NULL` | Path file materi di storage |
| `created_at` | `timestamp` | YES | `NULL` | Waktu pembuatan data |
| `updated_at` | `timestamp` | YES | `NULL` | Waktu pembaruan terakhir |

---

## Controller & Route

- **Controller:**
  - `App\Http\Controllers\Guru\MateriController` (`app/Http/Controllers/Guru/MateriController.php`)
  - `App\Http\Controllers\Murid\MuridController` (`app/Http/Controllers/Murid/MuridController.php`)
- **Middleware terkait:**
  - `IsLoggedIn:guru`, `IsLoggedIn:murid`, `IsLoggedIn:guru,murid`

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `GET\|HEAD` | `/guru/materi` | `guru.materi` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/guru/materi/create` | `guru.materi.create` | `web`, `IsLoggedIn:guru` |
| `POST` | `/guru/materi` | `guru.materi.store` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/guru/materi/{id}/edit` | `guru.materi.edit` | `web`, `IsLoggedIn:guru` |
| `PUT` | `/guru/materi/{id}` | `guru.materi.update` | `web`, `IsLoggedIn:guru` |
| `DELETE` | `/guru/materi/{id}` | `guru.materi.destroy` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/murid/materi` | `murid.dashboard` | `web`, `IsLoggedIn:murid` |
| `GET\|HEAD` | `/murid/materi/{id}` | `murid.materi.show` | `web`, `IsLoggedIn:murid` |
| `GET\|HEAD` | `/materi/{id}/file` | `materi.file` | `web`, `IsLoggedIn:guru,murid` |

## Validasi

Pada `MateriController`:

- File materi wajib diisi saat `store` dan opsional saat `update`, disimpan ke direktori `materi` menggunakan `$request->file('file')->store('materi')`.

## Hak Akses

- **Guru (`IsLoggedIn:guru`):** Hanya dapat mengelola materi yang `user_id`-nya sama dengan ID guru yang login (`materiGuru($id)`).
- **Murid (`IsLoggedIn:murid`):** Hanya dapat melihat materi yang `rombel_id`-nya sama dengan `rombel_id` milik murid (`$this->rombelId()`).
- **Unduh File (`materi.file`):** Diperiksa dengan `abort_unless($boleh && $materi->file && Storage::exists($materi->file), 404)`.

## View (Blade)

- `resources/views/guru/materi/index.blade.php` — Daftar materi guru dengan filter rombel & urutan.
- `resources/views/guru/materi/create.blade.php` — Form tambah/edit materi.
- `resources/views/murid/dashboard.blade.php` — Daftar materi untuk murid.
- `resources/views/murid/detail-materi.blade.php` — Detail materi dan tombol unduh file untuk murid.

## Flow

1. Guru membuka `/guru/materi`, lalu membuat materi baru melalui `/guru/materi/create` dan mengirim ke `POST /guru/materi`.
2. `MateriController@store` menyimpan file ke storage `materi` dan membuat record `Materi` dengan `user_id` guru.
3. Murid membuka `/murid/materi` (`murid.dashboard`) untuk melihat materi rombelnya, lalu membuka `/murid/materi/{id}` untuk detail.
4. Saat mengunduh file melalui `/materi/{id}/file`, `MuridController@materiFile` memverifikasi kepemilikan guru atau rombel murid sebelum menjalankan `Storage::download()`.

## Example

### Controller (`app/Http/Controllers/Murid/MuridController.php`)

```php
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
```

## Edge Cases

- **File tidak ditemukan di storage:** `Storage::exists($materi->file)` mengembalikan `false` → `abort_unless(..., 404)` menghentikan request dengan `404`.
- **Murid mengakses materi rombel lain:** Query `where('rombel_id', $this->rombelId())->findOrFail($id)` mengembalikan `404`.

---

## Testing

- [x] Pengujian CRUD materi guru dan akses materi murid tercakup pada `tests/Feature/LearnDeskTest.php`.

---

## Deployment

- [x] Jalankan `php artisan migrate` untuk tabel `materis`.
- [x] Pastikan direktori `storage/app/private/materi` (atau disk default) dapat ditulis oleh aplikasi.

**Rollback:**

1. Kembalikan `MateriController.php`, `MuridController.php`, dan `routes/web.php` ke versi sebelumnya.

## Changelog & Catatan

- [Tanggal]: Inisialisasi dokumentasi engineering Materi Pembelajaran sesuai implementasi akhir di repository LearnDesk.

## Definition of Done

- [x] CRUD `MateriController` dan akses materi `MuridController` terimplementasi.
- [x] Validasi hak akses file berjalan aman (`404` jika tidak berwenang).
- [x] Dokumentasi engineering selaras dengan kode aktual di repository.

//penutup
