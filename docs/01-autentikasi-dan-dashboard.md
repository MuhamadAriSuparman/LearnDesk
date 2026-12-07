//autentikasi dan dashboard

# Autentikasi dan Dashboard

## 01 — Autentikasi dan Dashboard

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

Menyediakan sistem autentikasi berbasis email dan kata sandi untuk 3 role pengguna (`admin`, `guru`, `murid`), registrasi mandiri akun murid menggunakan NIS yang sudah didaftarkan guru, pembatasan akses rute berbasis middleware `IsLoggedIn`, serta halaman dashboard yang terpisah untuk masing-masing role (`admin`, `guru`, `murid`).

## Acceptance Criteria

- [x] Halaman login (`/login`) dapat diakses oleh pengguna dan menampilkan formulir email serta kata sandi.
- [x] Proses login memvalidasi format email dan kata sandi, melakukan autentikasi `Auth::attempt()`, meregenerasi session ID setelah berhasil masuk, dan mengarahkan ke halaman sesuai role (`admin.dashboard`, `guru.dashboard`, atau `murid.kuis`).
- [x] Login gagal mengembalikan pengguna ke halaman login dengan pesan error pada field `email` dan mempertahankan input `email`.
- [x] Halaman registrasi (`/register`) memungkinkan murid mendaftarkan akun menggunakan `name`, `nis`, `email` (akhiran `.com`), dan `password` dengan mencocokkan NIS & nama pada tabel `siswas`.
- [x] Proses logout (`POST /logout`) mengeluarkan pengguna, menginvalidasi session, meregenerasi CSRF token, dan mengarahkan ke `/login`.
- [x] Middleware `IsLoggedIn` membatasi akses route sesuai daftar role yang diizinkan, mengarahkan tamu ke `/login` (`redirect()->guest()`), dan mengarahkan pengguna yang tidak berwenang ke halaman utama rolenya.
- [x] Dashboard Admin (`admin.dashboard`) menampilkan ringkasan jumlah guru, murid, rombel, dan kuis, sedangkan Dashboard Guru (`guru.dashboard`) dan Dashboard Murid (`murid.dashboard` / `murid.kuis`) menampilkan konten khusus masing-masing role.

**Out of scope:**

- Pendaftaran akun mandiri untuk role `admin` dan `guru` (dikelola oleh Admin melalui CRUD Users).
- Fitur lupa kata sandi / reset password mandiri via email (meski tabel `password_reset_tokens` tersedia dari bawaan Laravel).
- Halaman profil akun dan ubah kata sandi mandiri.

---

## Table

### Tabel `users`

- **Table name:** `users`
- **Model:** `App\Models\User` (`app/Models/User.php`)
- **Migration:** `database/migrations/0001_01_01_000000_create_users_table.php`, `database/migrations/2026_12_02_061609_add_role_to_users_table.php`, `database/migrations/2026_12_04_000001_add_username_to_users_and_user_id_to_siswas.php`
- **Relasi:**
  - `rombels()` → `HasMany` ke `App\Models\Rombel` (`rombels.user_id`)
  - `siswa()` → `HasOne` ke `App\Models\Siswa` (`siswas.user_id`)
  - `pengerjaanKuis()` → `HasMany` ke `App\Models\PengerjaanKuis` (`pengerjaan_kuis.user_id`)
  - `notifikasis()` → `HasMany` ke `App\Models\Notifikasi` (`notifikasis.user_id`)

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | `bigint unsigned` | NO | `AUTO_INCREMENT` | Primary key |
| `name` | `varchar(255)` | NO | `-` | Nama lengkap pengguna |
| `username` | `varchar(255)` | YES | `NULL` | Username unik pengguna |
| `email` | `varchar(255)` | NO | `-` | Alamat email login (`UNIQUE`) |
| `email_verified_at` | `timestamp` | YES | `NULL` | Waktu verifikasi email (cast `datetime`) |
| `password` | `varchar(255)` | NO | `-` | Kata sandi terenkripsi (cast `hashed`, hidden) |
| `role` | `varchar(255)` | NO | `'murid'` | Peran pengguna: `admin`, `guru`, `murid` |
| `remember_token` | `varchar(100)` | YES | `NULL` | Token ingat saya (hidden) |
| `created_at` | `timestamp` | YES | `NULL` | Waktu pembuatan data |
| `updated_at` | `timestamp` | YES | `NULL` | Waktu pembaruan terakhir |

*(Tabel pendukung yang dibaca oleh `Admin\DashboardController`: `users`, `rombels`, `kuis`; dan untuk registrasi murid: `siswas`.)*

---

## Controller & Route

- **Controller:**
  - `App\Http\Controllers\AuthController` (`app/Http/Controllers/AuthController.php`)
  - `App\Http\Controllers\Admin\DashboardController` (`app/Http/Controllers/Admin/DashboardController.php`)
  - `App\Http\Controllers\Murid\MuridController` (`app/Http/Controllers/Murid/MuridController.php`)
- **Middleware terkait:**
  - `App\Http\Middleware\IsLoggedIn` (`app/Http/Middleware/IsLoggedIn.php`), didaftarkan dengan alias `'IsLoggedIn'` di `bootstrap/app.php`.

| Method | URL | Route name | Middleware |
| --- | --- | --- | --- |
| `GET\|HEAD` | `/` | `home` | `web` |
| `GET\|HEAD` | `/login` | `login` | `web` |
| `POST` | `/login` | `login.store` | `web` |
| `GET\|HEAD` | `/register` | `register` | `web` |
| `POST` | `/register` | `register.store` | `web` |
| `POST` | `/logout` | `logout` | `web` |
| `GET\|HEAD` | `/admin/dashboard` | `admin.dashboard` | `web`, `IsLoggedIn:admin` |
| `GET\|HEAD` | `/guru/dashboard` | `guru.dashboard` | `web`, `IsLoggedIn:guru` |
| `GET\|HEAD` | `/murid/materi` | `murid.dashboard` | `web`, `IsLoggedIn:murid` |
| `GET\|HEAD` | `/murid/kuis` | `murid.kuis` | `web`, `IsLoggedIn:murid` |

## Validasi

Pada `AuthController@login`:

- `email` : `['required', 'email']`
- `password` : `['required', 'string']`
- Opsi `$request->boolean('remember')` diteruskan ke `Auth::attempt($credentials, ...)`.

Pada `AuthController@register`:

- `name` : `['required', 'string', 'max:255']`
- `nis` : `['required', 'string', 'max:50']`
- `email` : `['required', 'email', 'unique:users,email', 'regex:/^[^@\s]+@[^@\s]+\.com$/i']`
- `password` : `['required', 'string', 'min:6']`

## Hak Akses

- **Guest:** Dapat membuka `/`, `/login`, dan `/register`. Jika mengakses rute yang dilindungi `IsLoggedIn` tanpa login, diarahkan ke `route('login')` dengan flash `error`.
- **Authenticated (`IsLoggedIn`):**
  - Role `admin` → hanya dapat mengakses prefix `/admin/*` (termasuk `GET /admin/dashboard`).
  - Role `guru` → hanya dapat mengakses prefix `/guru/*` (termasuk `GET /guru/dashboard`).
  - Role `murid` → hanya dapat mengakses prefix `/murid/*` (termasuk `GET /murid/materi` dan `GET /murid/kuis`).
- **Pembatasan Role (`IsLoggedIn`):**
  - `IsLoggedIn::handle()` memeriksa `auth()->check()` dan `in_array(auth()->user()->role, $roles)`. Jika role tidak sesuai, pengguna diarahkan ke halaman utama rolenya (`admin.dashboard`, `guru.dashboard`, atau `murid.kuis`) dengan pesan error `'Tidak bisa mengakses halaman tersebut.'`.

## View (Blade)

- **File utama:**
  - `resources/views/welcome.blade.php` — Halaman utama aplikasi.
  - `resources/views/auth/login.blade.php` — Halaman masuk pengguna.
  - `resources/views/auth/register.blade.php` — Halaman registrasi akun murid menggunakan NIS.
  - `resources/views/admin/dashboard.blade.php` — Dashboard Admin (menampilkan ringkasan jumlah guru, murid, rombel, dan kuis).
  - `resources/views/guru/dashboard.blade.php` — Dashboard Guru.
  - `resources/views/murid/dashboard.blade.php` — Halaman Materi / Beranda Murid.

## Flow

1. Pengguna mengakses `/login` (`route('login')`) dan mengisi `email` serta `password`, lalu mengirim formulir ke `POST /login` (`login.store`).
2. `AuthController@login` memvalidasi input, lalu memanggil `Auth::attempt($credentials, $request->boolean('remember'))`.
3. Jika gagal, pengguna dikembalikan ke halaman login dengan error `'Email atau password salah.'` pada field `email` dan input `email` dipertahankan.
4. Jika berhasil, session diregenerasi (`$request->session()->regenerate()`) dan pengguna diarahkan sesuai role:
   - `murid` → `redirect()->intended(route('murid.kuis'))`
   - `admin` → `redirect()->route('admin.dashboard')`
   - `guru` → `redirect()->route('guru.dashboard')`
   - Jika role tidak dikenali → `Auth::logout()` dan diarahkan ke `route('login')` dengan flash `error`.
5. Untuk registrasi murid (`POST /register`), `AuthController@register` mencocokkan `nis` dan `name` pada tabel `siswas`, memastikan NIS belum memiliki `user_id`, lalu membuat `User` baru dengan role `murid` di dalam `DB::transaction()` dan mengaitkan `siswas.user_id`.
6. Saat pengguna menekan tombol keluar, formulir mengirim `POST /logout` (`route('logout')`). `AuthController@logout` memanggil `Auth::logout()`, menginvalidasi session, meregenerasi token CSRF, dan mengarahkan ke `route('login')`.

## Example

### Migration (`database/migrations/0001_01_01_000000_create_users_table.php`)

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->rememberToken();
    $table->timestamps();
});
```

### Routes (`routes/web.php`)

```php
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['IsLoggedIn:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});
```

### Controller (`app/Http/Controllers/AuthController.php`)

```php
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        $role = Auth::user()->role;

        if ($role == 'murid') {
            return redirect()->intended(route('murid.kuis'));
        }

        if ($role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role == 'guru') {
            return redirect()->route('guru.dashboard');
        }

        Auth::logout();

        return redirect()->route('login')
            ->with('error', 'Role akun tidak dikenali.');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
}
```

### Controller (`app/Http/Controllers/Admin/DashboardController.php`)

```php
public function index()
{
    $jumlah = [
        'guru' => User::where('role', 'guru')->count(),
        'murid' => User::where('role', 'murid')->count(),
        'rombel' => Rombel::count(),
        'kuis' => Kuis::count(),
    ];

    return view('admin.dashboard', compact('jumlah'));
}
```

## Edge Cases

- **Kredensial tidak valid:** `Auth::attempt()` mengembalikan `false` → redirect kembali dengan pesan error `'Email atau password salah.'` tanpa membocorkan apakah email terdaftar atau tidak.
- **Registrasi murid dengan NIS tidak valid / ganda / sudah terdaftar:** `AuthController@register` menolak jika NIS tidak ditemukan di tabel `siswas`, ditemukan lebih dari satu kali, nama tidak cocok dengan `nama_siswa`, atau `user_id` sudah terisi.
- **Akses tanpa otorisasi role:** `IsLoggedIn` langsung mengarahkan pengguna ke halaman utama rolenya dengan pesan error `'Tidak bisa mengakses halaman tersebut.'`.
- **Akses tamu ke halaman terproteksi:** `IsLoggedIn` memanggil `redirect()->guest(route('login'))` sehingga setelah login murid dapat diarahkan kembali ke URL tujuan (misalnya link kuis).
- **Keamanan session:** `session()->regenerate()` mencegah *session fixation* saat login, sedangkan `invalidate()` + `regenerateToken()` membersihkan session dan token saat logout.

---

## Testing

Pengujian otomatis berada di `tests/Feature/ExampleTest.php` dan `tests/Feature/LearnDeskTest.php`:

- [x] `ExampleTest::test_the_application_returns_a_successful_response` : `GET /` mengembalikan status `200`.
- [x] `LearnDeskTest` : mencakup pengujian autentikasi, pembatasan akses role melalui middleware `IsLoggedIn`, serta alur fitur utama LearnDesk.

---

## Deployment

- [x] Jalankan migration dasar (`php artisan migrate`) untuk tabel `users`, `siswas`, `rombels`, `kuis`, dan tabel pendukung lainnya.
- [x] Jalankan seeder (`php artisan db:seed`) untuk menyediakan akun awal.
- [x] Pastikan alias middleware `'IsLoggedIn' => IsLoggedIn::class` terdaftar di `bootstrap/app.php`.
- [x] Pastikan driver session (`SESSION_DRIVER`) dan koneksi database di `.env` aktif.

**Rollback:**

1. Nonaktifkan rute atau kembalikan `routes/web.php`, `bootstrap/app.php`, `AuthController.php`, dan `Admin/DashboardController.php` ke versi sebelumnya.
2. Jika diperlukan rollback skema penuh pada lingkungan baru: `php artisan migrate:rollback`.

## Changelog & Catatan

- [Tanggal]: Inisialisasi dokumentasi engineering Autentikasi dan Dashboard sesuai implementasi akhir di repository LearnDesk.

## Definition of Done

- [x] Migration, model `User`, dan relasi dasar tersedia dan teruji.
- [x] `AuthController`, `Admin\DashboardController`, dan `IsLoggedIn` terimplementasi sesuai konvensi proyek.
- [x] Seluruh view Blade login, register, dan dashboard masing-masing role berjalan responsif.
- [x] Pengujian fitur (`ExampleTest` dan `LearnDeskTest`) tersedia.
- [x] Dokumentasi engineering selaras dengan kode aktual di repository.

//penutup
