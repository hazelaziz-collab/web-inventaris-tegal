<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_movements', function (Blueprint $table) {
            $table->id();
            // Riwayat adalah jejak audit: simpan salinan identitas barang dan
            // jangan hapus riwayat saat barang dihapus permanen.
            $table->foreignId('item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->string('item_nama', 180)->nullable();
            $table->string('item_kode', 40)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('tipe', ['masuk', 'keluar', 'pinjam', 'kembali', 'perbaikan', 'pindah']);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_movements');
    }
};
