<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kembali', function (Blueprint $table) {
            $table->id('id_kembali');
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            $table->foreignId('id_buku')->constrained('books', 'id_buku')->onDelete('cascade');
            $table->foreignId('id_pinjam')->constrained('pinjam', 'id_pinjam')->onDelete('cascade');
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali');
            Schema::create('denda', function (Blueprint $table) {
                $table->id('id_denda');
                $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
                $table->foreignId('id_pinjam')->constrained('pinjam', 'id_pinjam')->onDelete('cascade');
                $table->date('tgl_pinjam');
                $table->date('tgl_kembali');
                $table->integer('tarif_denda');
                $table->string('jns_denda');
                $table->timestamps();
            });
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kembali');
    }
};