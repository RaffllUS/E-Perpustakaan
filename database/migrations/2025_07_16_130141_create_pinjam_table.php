<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pinjam', function (Blueprint $table) {
            $table->id('id_pinjam');
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            $table->foreignId('id_buku')->constrained('books', 'id_buku')->onDelete('cascade');
            $table->date('tgl_pinjam');
            $table->enum('status', ['dipinjam', 'kembali'])->default('dipinjam');
            $table->foreignId('id_admin')->nullable()->constrained('admins', 'id_admin')->onDelete('set null');
            $table->date('tgl_kembali')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjam');
    }
};
