<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();

            // Relasi ke user
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Jenis pengajuan
            $table->enum('jenis', ['cuti', 'pelatihan']);

            // Keterangan
            $table->text('keterangan');

            // Tanggal
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            // Status
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};