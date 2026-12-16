<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip', 18)->nullable()->unique()->after('name');
            $table->string('status_pegawai', 20)->nullable()->after('nip');
            $table->string('pangkat', 80)->nullable()->after('status_pegawai');
            $table->string('golongan', 10)->nullable()->after('pangkat');
            $table->string('unit_kerja', 120)->nullable()->after('jabatan');
            $table->date('tmt')->nullable()->after('unit_kerja');
            $table->string('jenis_kelamin', 1)->nullable()->after('tmt');
            $table->string('tempat_lahir', 80)->nullable()->after('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('alamat', 255)->nullable()->after('tempat_lahir');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nip']);
            $table->dropColumn([
                'nip',
                'status_pegawai',
                'pangkat',
                'golongan',
                'unit_kerja',
                'tmt',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'alamat',
            ]);
        });
    }
};
