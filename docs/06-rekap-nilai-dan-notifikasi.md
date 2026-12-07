//rekap nilai dan notifikasi

# Rekap Nilai dan Notifikasi (Guru & Murid)

## 06 — Rekap Nilai dan Notifikasi (Guru & Murid)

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

Menyediakan fitur bagi Guru untuk melihat rekap nilai per rombel dan detail per kuis/murid, mengekspor rekap nilai ke Excel, serta mengirim notifikasi langsung ke akun murid (`notifikasis`) yang akan tampil saat murid membuka halaman kuis.

## Acceptance Criteria

- [x] Guru dapat melihat ringkasan rekap nilai per rombel (`/guru/rekap-nilai`).
- [x] Guru dapat melihat detail rekap nilai (`/guru/rekap-nilai/{id}`) dan data lengkap nilai (`/guru/rekap-nilai/{id}/lengkap`).
- [x] Guru dapat mengekspor rekap nilai ke file Excel (`/guru/rekap-nilai/{id}/export`).
- [x] Guru dapat mengirim notifikasi kepada murid tertentu (`POST /guru/rekap-nilai/{id}/siswa/{siswa}/notif`).
- [x] Murid menerima notifikasi yang belum dibaca (`dibaca = false`) saat membuka `/murid/kuis`, dan sistem otomatis menandainya sebagai sudah dibaca (`dibaca = true`).

**Out of scope:**

- Pengiriman notifikasi via email atau push notification eksternal (notifikasi disimpan di database `notifikasis` dan ditampilkan di aplikasi).

---

## Table

### Tabel `notifikasis`

- **Table name:** `notifikasis`
- **Model:** `App\Models\Notifikasi` (`app/Models/Notifikasi.php`)
- **Relasi:**
  - `user()` → `BelongsTo` ke `App\Models\User` (`notifikasis.user_id`)

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | NO | `AUTO_INCREMENT` | Primary key |
| `user_id` | `bigint unsigned` | NO | `-` | Foreign key ke `users.id` (murid penerima) |
| `pesan` | `varchar(255)` | NO | `-` | Isi pesan notifikasi dari guru |
| `dibaca` | `tinyint(1)` | NO | `0` | Status sudah dibaca (`0` / `1`) |
| `created_at` | `timestamp` | YES | `NULL` | Waktu pembuatan data |
| `updated_at` | `timestamp` | YES | `NULL` | Waktu pembaruan terakhir |

*(Tabel pendukung yang dibaca oleh `RekapNilaiController`: `rombels`, `siswas`, `kuis`, `kuis_shares`, `pengerjaan_kuis`.)*

---

## Controller & Route

- **Controller:**
  - `App\Http\Controllers\Guru\RekapNilaiController` (`app/Http/Controllers/Guru/RekapNilaiController.php`)
  - `App\Http\Controllers\Murid\MuridController` (`app/Http/Controllers/Murid/MuridController.php`)

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `GET\|HEAD` | `/guru/rekap-nilai` | `guru.rekap-nilai` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/guru/rekap-nilai/{id}` | `guru.detail-rekap-nilai` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/guru/rekap-nilai/{id}/lengkap` | `guru.data-lengkap-nilai` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/guru/rekap-nilai/{id}/export` | `guru.rekap-nilai.export` | `web`, `IsLoggedIn:guru` |
| `POST` | `/guru/rekap-nilai/{id}/siswa/{siswa}/notif` | `guru.rekap-nilai.notif` | `web`, `IsLoggedIn:guru` |

## Hak Akses

- **Guru (`IsLoggedIn:guru`):** Hanya dapat melihat, mengekspor, dan mengirim notifikasi untuk rombel/siswa yang berada di bawah kepemilikan guru tersebut.
- **Murid (`IsLoggedIn:murid`):** Hanya melihat notifikasi dengan `user_id` miliknya sendiri di `MuridController@kuis`.

## View (Blade)

- `resources/views/guru/rekap-nilai.blade.php` — Daftar rekap nilai per rombel.
- `resources/views/guru/detail-rekap-nilai.blade.php` — Detail rekap nilai dan tombol kirim notifikasi.
- `resources/views/guru/data-lengkap-nilai.blade.php` — Data lengkap nilai murid.

## Flow

1. Guru membuka `/guru/rekap-nilai` untuk melihat daftar rombel, lalu masuk ke `/guru/rekap-nilai/{id}` atau `/guru/rekap-nilai/{id}/lengkap`.
2. Guru dapat mengunduh rekap nilai dalam format Excel melalui `/guru/rekap-nilai/{id}/export`.
3. Guru dapat mengirim pesan notifikasi ke murid melalui `POST /guru/rekap-nilai/{id}/siswa/{siswa}/notif` yang membuat record di tabel `notifikasis` dengan `dibaca = false`.
4. Saat murid membuka `/murid/kuis`, `MuridController@kuis` mengambil notifikasi dengan `dibaca = false` untuk ditampilkan, lalu memperbarui `dibaca = true`.

## Edge Cases

- **Murid belum memiliki akun (`siswas.user_id` masih `null`):** Notifikasi hanya dapat dikirim ke murid yang sudah memiliki `user_id` terdaftar.

---

## Testing

- [x] Pengujian rekap nilai, export Excel, dan pengiriman notifikasi tercakup pada `tests/Feature/LearnDeskTest.php`.

---

## Deployment

- [x] Pastikan tabel `notifikasis` dan tabel pengerjaan kuis sudah termigrasi.

**Rollback:**

1. Kembalikan `RekapNilaiController.php` dan `routes/web.php` ke versi sebelumnya.

## Changelog & Catatan

- [Tanggal]: Inisialisasi dokumentasi engineering Rekap Nilai dan Notifikasi sesuai implementasi akhir di repository LearnDesk.

## Definition of Done

- [x] `RekapNilaiController` dan mekanisme notifikasi murid berjalan sesuai spesifikasi.
- [x] Dokumentasi engineering selaras dengan kode aktual di repository.

//penutup
