//kuis dan pengerjaan kuis

# Kuis dan Pengerjaan Kuis (Guru & Murid)

## 05 — Kuis dan Pengerjaan Kuis (Guru & Murid)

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

Menyediakan fitur bagi Guru untuk membuat kuis beserta soal (pilihan ganda/isian) melalui form maupun template Excel, membagikan link kuis bertoken (`kuis_shares`) ke rombel, mengaktifkan/menonaktifkan link, serta fitur bagi Murid untuk membuka link kuis, mengerjakan kuis dengan timer, mencatat pelanggaran, dan menyimpan jawaban serta nilai otomatis.

## Acceptance Criteria

- [x] Guru dapat melihat daftar kuis (`/guru/kuis`), mengunduh template soal Excel (`/guru/kuis/template`), mengunggah soal per rombel (`/guru/kuis/{rombel}/upload`), membuat kuis (`POST /guru/kuis`), dan menghapus kuis (`DELETE /guru/kuis/{id}`).
- [x] Guru dapat membagikan kuis ke rombel (`POST /guru/kuis/share`) yang menghasilkan `token` unik 64 karakter serta mengaktifkan/menonaktifkan status `aktif` (`PATCH /guru/kuis/share/{id}`).
- [x] Murid dapat melihat daftar kuis aktif rombelnya (`/murid/kuis`) atau menempelkan link kuis (`POST /murid/kuis/buka-link`).
- [x] Murid dapat membuka halaman pengerjaan (`/murid/kuis/{token}`), memulai pengerjaan (`POST /murid/kuis/{token}/mulai`), mencatat pelanggaran (`POST /murid/kuis/{token}/pelanggaran`), dan menyelesaikan kuis (`POST /murid/kuis/{token}/selesai`).

**Out of scope:**

- Koreksi esai manual oleh guru (penilaian otomatis berdasarkan pencocokan kunci jawaban pada `soals`).

---

## Table

### Tabel `kuis`, `soals`, `kuis_shares`, `pengerjaan_kuis`, `jawaban_murids`, `pelanggarans`

- **Models:** `Kuis`, `Soal`, `KuisShare`, `PengerjaanKuis`, `JawabanMurid`, `Pelanggaran`
- **Migration:** `database/migrations/2026_12_04_000003_create_kuis_tables.php`

| Tabel | Kolom Utama | Keterangan |
| --- | --- | --- |
| `kuis` | `id`, `user_id`, `rombel_id`, `judul`, `durasi`, `catatan` | Data induk kuis milik guru untuk rombel tertentu |
| `soals` | `id`, `kuis_id`, `tipe`, `bacaan`, `pertanyaan`, `opsi_a`..`opsi_d`, `kunci` | Daftar soal dan kunci jawaban kuis |
| `kuis_shares` | `id`, `kuis_id`, `rombel_id`, `token` (`varchar(64)`), `aktif`, `dibagikan_at` | Link token pembagian kuis ke rombel |
| `pengerjaan_kuis` | `id`, `kuis_share_id`, `user_id`, `mulai_at`, `selesai_at`, `nilai`, `jumlah_pelanggaran` | Sesi pengerjaan kuis oleh murid |
| `jawaban_murids` | `id`, `pengerjaan_kuis_id`, `soal_id`, `jawaban`, `benar` | Jawaban murid per soal |
| `pelanggarans` | `id`, `pengerjaan_kuis_id`, `jenis` | Log pelanggaran saat pengerjaan kuis |

---

## Controller & Route

- **Controller:**
  - `App\Http\Controllers\Guru\KuisController` (`app/Http/Controllers/Guru/KuisController.php`)
  - `App\Http\Controllers\Murid\MuridController` (`app/Http/Controllers/Murid/MuridController.php`)

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `GET\|HEAD` | `/guru/kuis` | `guru.kuis` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/guru/kuis/template` | `guru.kuis.template` | `web`, `IsLoggedIn:guru` |
| `POST` | `/guru/kuis` | `guru.kuis.store` | `web`, `IsLoggedIn:guru` |
| `POST` | `/guru/kuis/share` | `guru.kuis.share` | `web`, `IsLoggedIn:guru` |
| `PATCH` | `/guru/kuis/share/{id}` | `guru.kuis.share.toggle` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/guru/kuis/{rombel}/upload` | `guru.kuis.upload` | `web`, `IsLoggedIn:guru` |
| `DELETE` | `/guru/kuis/{id}` | `guru.kuis.destroy` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/murid/kuis` | `murid.kuis` | `web`, `IsLoggedIn:murid` |
| `POST` | `/murid/kuis/buka-link` | `murid.kuis.buka-link` | `web`, `IsLoggedIn:murid` |
| `GET\|HEAD` | `/murid/kuis/{token}` | `murid.kuis.pengerjaan` | `web`, `IsLoggedIn:murid` |
| `POST` | `/murid/kuis/{token}/mulai` | `murid.kuis.mulai` | `web`, `IsLoggedIn:murid` |
| `POST` | `/murid/kuis/{token}/pelanggaran` | `murid.kuis.pelanggaran` | `web`, `IsLoggedIn:murid` |
| `POST` | `/murid/kuis/{token}/selesai` | `murid.kuis.selesai` | `web`, `IsLoggedIn:murid` |

## Validasi & Hak Akses

- **Guru (`IsLoggedIn:guru`):** Mengelola kuis, upload soal, dan share token untuk rombel miliknya.
- **Murid (`IsLoggedIn:murid`):** Hanya dapat mengakses kuis yang `kuis_shares.aktif = true` dan `rombel_id` sesuai dengan `rombel_id` milik murid.

## View (Blade)

- `resources/views/guru/kuis/*` — Halaman daftar kuis, upload soal, dan pengaturan share link.
- `resources/views/murid/kuis/*` — Halaman daftar kuis murid, input link kuis, dan halaman pengerjaan kuis.

## Flow

1. Guru membuat kuis dan mengunggah soal melalui `/guru/kuis`, lalu membagikan link token (`kuis_shares`) ke rombel tujuan.
2. Murid membuka `/murid/kuis` atau menempelkan link kuis pada form `buka-link` (`POST /murid/kuis/buka-link`).
3. Murid membuka `/murid/kuis/{token}` dan menekan tombol mulai (`POST /murid/kuis/{token}/mulai`) yang mencatat `mulai_at` pada `pengerjaan_kuis`.
4. Jika terjadi pelanggaran (misalnya pindah tab), frontend mengirim `POST /murid/kuis/{token}/pelanggaran` yang menyimpan record ke `pelanggarans` dan memperbarui `jumlah_pelanggaran`.
5. Saat selesai (`POST /murid/kuis/{token}/selesai`), sistem menyimpan jawaban ke `jawaban_murids`, menghitung nilai akhir, dan mencatat `selesai_at`.

## Edge Cases

- **Link kuis nonaktif:** Jika `kuis_shares.aktif` bernilai `false`, murid tidak dapat memulai atau melanjutkan pengerjaan.
- **Kuis sudah diselesaikan:** Murid yang sudah memiliki `selesai_at` pada `pengerjaan_kuis` tidak dapat mengirim ulang pengerjaan.

---

## Testing

- [x] Pengujian pembuatan kuis, share link, pengerjaan kuis, pelanggaran, dan submit nilai tercakup pada `tests/Feature/LearnDeskTest.php`.

---

## Deployment

- [x] Jalankan `php artisan migrate` untuk seluruh tabel kuis (`2026_12_04_000003_create_kuis_tables.php`).

**Rollback:**

1. Kembalikan `KuisController.php`, `MuridController.php`, dan `routes/web.php` ke versi sebelumnya.

## Changelog & Catatan

- [Tanggal]: Inisialisasi dokumentasi engineering Kuis dan Pengerjaan Kuis sesuai implementasi akhir di repository LearnDesk.

## Definition of Done

- [x] Seluruh alur pembuatan kuis, share token, pengerjaan, dan pencatatan pelanggaran berjalan sesuai spesifikasi.
- [x] Dokumentasi engineering selaras dengan kode aktual di repository.

//penutup
