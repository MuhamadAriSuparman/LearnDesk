<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Desain login memakai Username, jadi tabel users diberi kolom username
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
        });

        // Akun lama (yang dulu login pakai email) diberi username dari bagian depan emailnya,
        // supaya tetap bisa login. Jika bentrok, ditambah ID agar tetap unik.
        foreach (DB::table('users')->whereNull('username')->get() as $user) {
            $username = explode('@', $user->email)[0];

            if (DB::table('users')->where('username', $username)->exists()) {
                $username .= $user->id;
            }

            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        }

        // Menghubungkan data siswa dengan akun murid yang dipakai untuk login
        Schema::table('siswas', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('rombel_id')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
};
