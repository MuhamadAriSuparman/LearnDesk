<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materis', function (Blueprint $table) {
            $table->id();

            // Guru pemilik materi dan rombel tujuan materi
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rombel_id')->constrained('rombels')->cascadeOnDelete();

            $table->string('judul');
            $table->string('semester');
            $table->text('deskripsi')->nullable();

            // Lokasi file materi di storage (pdf/word/ppt)
            $table->string('file')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};
