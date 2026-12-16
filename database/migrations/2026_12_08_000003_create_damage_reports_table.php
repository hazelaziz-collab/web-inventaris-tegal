<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('damage_reports', function (Blueprint $table) {
            $table->id();
            // Laporan warga adalah jejak audit: simpan salinan identitas barang
            // dan jangan ikut terhapus saat barang dihapus permanen.
            $table->foreignId('item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->string('item_nama', 180)->nullable();
            $table->string('item_kode', 40)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pelapor', 120);
            $table->string('kontak', 100)->nullable();
            $table->text('deskripsi');
            $table->string('status', 20)->default('baru');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('damage_reports');
    }
};
