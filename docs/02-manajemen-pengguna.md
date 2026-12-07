//manajemen pengguna

# Manajemen Pengguna (Admin)

## 02 — Manajemen Pengguna (Admin)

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

Menyediakan fitur CRUD (Create, Read, Update, Delete) data master pengguna (`users`) khusus untuk role `admin`, lengkap dengan pencarian, filter berdasarkan role, pengurutan kolom, serta proteksi agar admin tidak dapat menghapus akunnya sendiri yang sedang aktif.

## Acceptance Criteria

- [x] Halaman daftar pengguna (`/admin/users`) hanya dapat diakses oleh role `admin` dan menampilkan data pengguna dengan paginasi 10 item per halaman.
- [x] Admin dapat mencari pengguna berdasarkan `name` atau `username`, memfilter berdasarkan `role` (`admin`, `guru`, `murid`), serta mengurutkan berdasarkan `name`, `role`, atau `created_at` (`asc`/`desc`).
- [x] Admin dapat menambahkan pengguna baru (`POST /admin/users`) dengan `name`, `username` (unik, `alpha_dash`), `role`, dan `password`, serta otomatis menghasilkan `email` dengan format `{username}@learndesk.test`.
- [x] Admin dapat memperbarui data pengguna (`PUT /admin/users/{id}`); jika `password` dikosongkan, password lama tetap dipertahankan.
- [x] Admin dapat menghapus pengguna (`DELETE /admin/users/{id}`), namun sistem menolak penghapusan jika target adalah akun yang sedang dipakai (`$user->id == $request->user()->id`).

**Out of scope:**

- Pengelolaan relasi `siswas` atau `rombels` langsung dari halaman CRUD Users Admin.
- Import massal pengguna oleh Admin (import murid dilakukan oleh Guru melalui fitur Rombel & Import Murid).

---

## Table

### Tabel `users`

- **Table name:** `users`
- **Model:** `App\Models\User` (`app/Models/User.php`)
- **Migration:** `database/migrations/0001_01_01_000000_create_users_table.php`, `database/migrations/2026_12_02_061609_add_role_to_users_table.php`, `database/migrations/2026_12_04_000001_add_username_to_users_and_user_id_to_siswas.php`
- **Relasi:** *(CRUD ini mengelola tabel `users` secara langsung sebagai data master)*

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | NO | `AUTO_INCREMENT` | Primary key |
| `name` | `varchar(255)` | NO | `-` | Nama lengkap pengguna |
| `username` | `varchar(255)` | YES | `NULL` | Username unik (`alpha_dash`) |
| `email` | `varchar(255)` | NO | `-` | Email login (`UNIQUE`, otomatis `{username}@learndesk.test` saat dibuat Admin) |
| `password` | `varchar(255)` | NO | `-` | Kata sandi terenkripsi (cast `hashed`, hidden) |
| `role` | `varchar(255)` | NO | `'murid'` | Peran pengguna: `admin`, `guru`, `murid` |
| `created_at` | `timestamp` | YES | `NULL` | Waktu pembuatan data |
| `updated_at` | `timestamp` | YES | `NULL` | Waktu pembaruan terakhir |

---

## Controller & Route

- **Controller:**
  - `App\Http\Controllers\Admin\UserController` (`app/Http/Controllers/Admin/UserController.php`)
- **Middleware terkait:**
  - `App\Http\Middleware\IsLoggedIn` (`IsLoggedIn:admin`)

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `GET\|HEAD` | `/admin/users` | `admin.users.index` | `web`, `IsLoggedIn:admin` |
| `GET\|HEAD` | `/admin/users/create` | `admin.users.create` | `web`, `IsLoggedIn:admin` |
| `POST` | `/admin/users` | `admin.users.store` | `web`, `IsLoggedIn:admin` |
| `GET\|HEAD` | `/admin/users/{id}/edit` | `admin.users.edit` | `web`, `IsLoggedIn:admin` |
| `PUT` | `/admin/users/{id}` | `admin.users.update` | `web`, `IsLoggedIn:admin` |
| `DELETE` | `/admin/users/{id}` | `admin.users.destroy` | `web`, `IsLoggedIn:admin` |

## Validasi

Pada `UserController@store`:

- `name` : `['required', 'string', 'max:255']`
- `username` : `['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username']`
- `role` : `['required', Rule::in(['admin', 'guru', 'murid'])]`
- `password` : `['required', 'string', 'min:6']`

Pada `UserController@update`:

- `name` : `['required', 'string', 'max:255']`
- `username` : `['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)]`
- `role` : `['required', Rule::in(['admin', 'guru', 'murid'])]`
- `password` : `['nullable', 'string', 'min:6']`

## Hak Akses

- **Admin (`IsLoggedIn:admin`):** Hanya pengguna dengan role `admin` yang dapat mengakses seluruh rute `/admin/users/*`.
- **Non-Admin (`guru`, `murid`, tamu):** Diarahkan oleh middleware `IsLoggedIn` ke halaman utama rolenya masing-masing atau `/login`.

## View (Blade)

- `resources/views/admin/users/index.blade.php` — Daftar pengguna dengan form pencarian, filter role, pengurutan, paginasi, dan tombol aksi Edit/Hapus.
- `resources/views/admin/users/form.blade.php` — Form tambah/edit pengguna (dipakai bersama oleh `create` dan `edit`).

## Flow

1. Admin membuka `/admin/users` (`admin.users.index`). Controller menerapkan filter pencarian (`q`), filter `role`, dan pengurutan (`urut`, `arah`), lalu mengembalikan data paginasi 10 baris per halaman.
2. Untuk menambah pengguna, Admin membuka `/admin/users/create` (`admin.users.create`), mengisi form, lalu mengirim `POST /admin/users` (`admin.users.store`).
3. `UserController@store` memvalidasi input, menetapkan `email` menjadi `{username}@learndesk.test`, menyimpan `User` baru, dan mengarahkan ke `admin.users.index` dengan flash `success`.
4. Untuk mengubah pengguna, Admin membuka `/admin/users/{id}/edit`, mengubah data, dan mengirim `PUT /admin/users/{id}`. Jika `password` kosong, key `password` dihapus dari array update.
5. Untuk menghapus pengguna, Admin mengirim `DELETE /admin/users/{id}`. Jika `$user->id == $request->user()->id`, sistem menolak dengan flash `error`.

## Example

### Controller (`app/Http/Controllers/Admin/UserController.php`)

```php
public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:50|alpha_dash|unique:users,username',
        'role' => ['required', Rule::in(['admin', 'guru', 'murid'])],
        'password' => 'required|string|min:6',
    ]);

    $data['email'] = $data['username'] . '@learndesk.test';

    User::create($data);

    return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
}
```

## Edge Cases

- **Menghapus akun sendiri:** `UserController@destroy` memeriksa `$user->id == $request->user()->id` dan mengembalikan `back()->with('error', 'Akun yang sedang dipakai tidak bisa dihapus.')`.
- **Password kosong saat update:** `empty($data['password'])` membuat `password` tidak ikut di-update sehingga hash password lama tetap aman.
- **Parameter pengurutan tidak valid:** Kolom `urut` dibatasi hanya `['name', 'role', 'created_at']` untuk mencegah SQL injection pada `orderBy`.

---

## Testing

Pengujian otomatis berada di `tests/Feature/LearnDeskTest.php`:

- [x] Verifikasi akses halaman daftar, tambah, edit, dan hapus pengguna oleh Admin serta pembatasan akses untuk non-Admin.

---

## Deployment

- [x] Pastikan migration `users` dan `add_username_to_users` sudah dijalankan (`php artisan migrate`).
- [x] Pastikan akun Admin awal tersedia melalui seeder.

**Rollback:**

1. Kembalikan `app/Http/Controllers/Admin/UserController.php` dan `routes/web.php` ke versi sebelumnya.

## Changelog & Catatan

- [Tanggal]: Inisialisasi dokumentasi engineering Manajemen Pengguna (Admin) sesuai implementasi akhir di repository LearnDesk.

## Definition of Done

- [x] CRUD `UserController` berjalan lengkap dengan validasi dan proteksi hapus akun sendiri.
- [x] View `admin/users/index.blade.php` dan `admin/users/form.blade.php` berjalan responsif.
- [x] Dokumentasi engineering selaras dengan kode aktual di repository.

//penutup
