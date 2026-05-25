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
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            // RELASI KE BUKU
            $table->foreignId('buku_id')
                ->constrained('buku')
                ->onDelete('cascade');

            // RELASI KE PEMINJAMAN
            $table->foreignId('peminjaman_id')
                ->constrained('peminjaman')
                ->onDelete('cascade');

            // RELASI KE USER
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            // DATA ULASAN
            $table->integer('rating');

            $table->text('komentar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
