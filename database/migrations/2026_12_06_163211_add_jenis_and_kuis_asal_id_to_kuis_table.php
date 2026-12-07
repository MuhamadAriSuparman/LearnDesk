<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            // Menandai apakah kuis biasa atau remedial.
            $table->string('jenis')->default('biasa');

            // Menghubungkan kuis remedial dengan kuis asal.
            $table->foreignId('kuis_asal_id')
                ->nullable()
                ->constrained('kuis')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            $table->dropForeign(['kuis_asal_id']);
            $table->dropColumn(['jenis', 'kuis_asal_id']);
        });
    }
};
