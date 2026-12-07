<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom user_id dan foreign key sudah tersedia di database.
        // Tidak perlu menambahkan keduanya lagi.
    }

    public function down(): void
    {
        // Tidak menghapus kolom atau foreign key yang sudah ada.
    }
};
