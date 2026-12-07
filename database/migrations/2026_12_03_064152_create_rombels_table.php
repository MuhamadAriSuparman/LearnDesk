<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rombels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nama_rombel');
            $table->timestamps();

            $table->unique(['user_id', 'nama_rombel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rombels');
    }
};