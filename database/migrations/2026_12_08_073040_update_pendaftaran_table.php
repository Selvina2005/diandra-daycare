<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            if (!Schema::hasColumn('pendaftaran', 'no_registrasi')) {
                $table->string('no_registrasi', 50)->nullable()->after('id_user');
            }
            if (!Schema::hasColumn('pendaftaran', 'no_telpon')) {
                $table->string('no_telpon', 15)->nullable()->after('nama_orangtua');
            }
            if (!Schema::hasColumn('pendaftaran', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_telpon');
            }
            if (!Schema::hasColumn('pendaftaran', 'kelompok_kelas')) {
                $table->string('kelompok_kelas', 50)->nullable()->after('jenis_kelamin');
            }
            if (!Schema::hasColumn('pendaftaran', 'berkas_kk')) {
                $table->string('berkas_kk')->nullable()->after('paket_layanan');
            }
            if (!Schema::hasColumn('pendaftaran', 'tanggal_daftar')) {
                $table->date('tanggal_daftar')->nullable()->after('berkas_akta');
            }
            if (!Schema::hasColumn('pendaftaran', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn([
                'no_registrasi',
                'no_telpon',
                'alamat',
                'kelompok_kelas',
                'berkas_kk',
                'tanggal_daftar',
            ]);
        });
    }
};