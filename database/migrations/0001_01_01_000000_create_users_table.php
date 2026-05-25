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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('foto')->nullable(); // <- hapus ->after('email')
            $table->string('password');
            $table->string('kota');
            $table->string('alamat');
            // TAMBAHAN
            $table->integer('jumlah_telat')
                ->default(0);

            $table->enum('status_akun', [
                'aktif',
                'nonaktif'
            ])->default('aktif');
            $table->timestamps();
        });
    }

};
