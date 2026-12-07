<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data kuis milik guru (dibuat dari upload file Excel soal)
        Schema::create('kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rombel_id')->constrained('rombels')->cascadeOnDelete();
            $table->string('judul');
            $table->unsignedInteger('durasi')->default(15); // dalam menit
            $table->text('catatan')->nullable();            // catatan/quote untuk murid
            $table->timestamps();
        });

        // Soal-soal milik sebuah kuis. tipe: pg, isian, benar_salah
        Schema::create('soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $table->string('tipe');
            $table->text('bacaan')->nullable();     // teks bacaan (untuk soal benar/salah)
            $table->text('pertanyaan');
            $table->string('opsi_a')->nullable();
            $table->string('opsi_b')->nullable();
            $table->string('opsi_c')->nullable();
            $table->string('opsi_d')->nullable();
            $table->string('kunci');                // a/b/c/d, teks isian, atau benar/salah
            $table->timestamps();
        });

        // Satu baris = satu kali guru membagikan kuis ke satu rombel (token unik)
        Schema::create('kuis_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $table->foreignId('rombel_id')->constrained('rombels')->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->boolean('aktif')->default(true);
            $table->timestamp('dibagikan_at')->useCurrent();
            $table->timestamps();
        });

        // Pengerjaan kuis oleh seorang murid pada satu pembagian
        Schema::create('pengerjaan_kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuis_share_id')->constrained('kuis_shares')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('mulai_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->unsignedInteger('nilai')->nullable();
            $table->unsignedInteger('jumlah_pelanggaran')->default(0); // diisi oleh trigger
            $table->timestamps();

            // Satu murid hanya boleh satu kali mengerjakan satu pembagian
            $table->unique(['kuis_share_id', 'user_id']);
        });

        // Jawaban murid untuk setiap soal
        Schema::create('jawaban_murids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengerjaan_kuis_id')->constrained('pengerjaan_kuis')->cascadeOnDelete();
            $table->foreignId('soal_id')->constrained('soals')->cascadeOnDelete();
            $table->text('jawaban')->nullable();
            $table->boolean('benar')->default(false);
            $table->timestamps();

             // Mencegah satu soal dijawab lebih dari satu kali dalam satu pengerjaan kuis
            $table->unique(['pengerjaan_kuis_id', 'soal_id']);
        });

        // Riwayat pelanggaran saat murid mengerjakan kuis
        Schema::create('pelanggarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengerjaan_kuis_id')->constrained('pengerjaan_kuis')->cascadeOnDelete();
            $table->string('jenis'); // keluar_fullscreen atau pindah_tab
            $table->timestamps();
        });

        // Notifikasi pengingat dari guru untuk murid
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('pesan');
            $table->boolean('dibaca')->default(false);
            $table->timestamps();
        });

        // TRIGGER: setiap ada pelanggaran baru, jumlah_pelanggaran
        // di tabel pengerjaan_kuis otomatis bertambah satu.
        DB::unprepared('
            CREATE TRIGGER trg_pelanggaran_tambah
            AFTER INSERT ON pelanggarans
            FOR EACH ROW
            BEGIN
                UPDATE pengerjaan_kuis
                SET jumlah_pelanggaran = jumlah_pelanggaran + 1
                WHERE id = NEW.pengerjaan_kuis_id;
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pelanggaran_tambah');

        Schema::dropIfExists('notifikasis');
        Schema::dropIfExists('pelanggarans');
        Schema::dropIfExists('jawaban_murids');
        Schema::dropIfExists('pengerjaan_kuis');
        Schema::dropIfExists('kuis_shares');
        Schema::dropIfExists('soals');
        Schema::dropIfExists('kuis');
    }
};
