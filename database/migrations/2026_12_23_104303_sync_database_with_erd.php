<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anak', function (Blueprint $table) {
            if (! Schema::hasColumn('anak', 'kelompok_kelas')) {
                $table->string('kelompok_kelas', 50)->nullable()->after('jenis_kelamin');
            }
            if (! Schema::hasColumn('anak', 'status_anak')) {
                $table->string('status_anak', 20)->default('Aktif')->after('paket_layanan');
            }
            if (Schema::hasColumn('anak', 'catatan_khusus')) {
                $table->dropColumn('catatan_khusus');
            }
        });

        Schema::table('tagihan', function (Blueprint $table) {
            if (! Schema::hasColumn('tagihan', 'no_invoice')) {
                $table->string('no_invoice', 50)->nullable()->unique()->after('id_anak');
            }
            if (! Schema::hasColumn('tagihan', 'jenis_tagihan')) {
                $table->string('jenis_tagihan', 50)->nullable()->after('no_invoice');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tagihan', function (Blueprint $table) {
            if (Schema::hasColumn('tagihan', 'jenis_tagihan')) {
                $table->dropColumn('jenis_tagihan');
            }
            if (Schema::hasColumn('tagihan', 'no_invoice')) {
                $table->dropUnique(['no_invoice']);
                $table->dropColumn('no_invoice');
            }
        });

        Schema::table('anak', function (Blueprint $table) {
            if (Schema::hasColumn('anak', 'status_anak')) {
                $table->dropColumn('status_anak');
            }
            if (Schema::hasColumn('anak', 'kelompok_kelas')) {
                $table->dropColumn('kelompok_kelas');
            }
            if (! Schema::hasColumn('anak', 'catatan_khusus')) {
                $table->text('catatan_khusus')->nullable()->after('paket_layanan');
            }
        });
    }
};
