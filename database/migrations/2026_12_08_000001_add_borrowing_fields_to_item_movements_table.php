<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('item_movements', function (Blueprint $table) {
            $table->string('peminjam', 150)->nullable()->after('tanggal');
            $table->date('jatuh_tempo')->nullable()->after('peminjam');
            $table->index(['tipe', 'jatuh_tempo']);
        });
    }

    public function down(): void
    {
        Schema::table('item_movements', function (Blueprint $table) {
            $table->dropIndex(['tipe', 'jatuh_tempo']);
            $table->dropColumn(['peminjam', 'jatuh_tempo']);
        });
    }
};
