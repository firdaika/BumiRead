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
        Schema::create('pengembalian', function (Blueprint $table) {

            $table->id();

            $table->foreignId('peminjaman_id')
                ->constrained('peminjaman')
                ->onDelete('cascade');

            $table->string('nama_peminjam');

            $table->string('email_peminjam');

            // USER AJUKAN PENGEMBALIAN
            $table->date('tanggal_pengajuan');

            // PETUGAS MENERIMA BUKU
            $table->date('tanggal_dikembalikan')
                ->nullable();

            // KONDISI BUKU
            $table->string('kondisi')
                ->nullable();

            // TOTAL DENDA
            $table->integer('denda')
                ->default(0);

            // TELAT BERAPA HARI
            $table->integer('telat_hari')
                ->default(0);

            $table->enum('status', [
                'pending',
                'tepat',
                'terlambat'
            ])->default('pending');

            $table->boolean('is_read')
                ->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};


