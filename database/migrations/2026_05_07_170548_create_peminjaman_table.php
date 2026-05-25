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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            $table->foreignId('buku_id')
                  ->constrained('buku')
                  ->onDelete('cascade');

            $table->string('nama_peminjam');

             $table->string('email_peminjam');

            $table->enum('durasi', [
                '3 Hari',
                '1 Minggu',
                '2 Minggu'
            ]);

            $table->date('tanggal_pengajuan');

            $table->date('tanggal_pinjam')->nullable();

            $table->date('tanggal_kembali')->nullable();

            $table->date('batas_ambil')->nullable();

            $table->enum('status', [
                'pending',
                'disetujui',
                'ditolak',
                'dipinjam',
                'menunggu_pengembalian',
                'dikembalikan',
                'dibatalkan'
            ])->default('pending');

            $table->boolean('is_read')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
