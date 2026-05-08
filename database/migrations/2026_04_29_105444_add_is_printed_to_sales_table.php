<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk menambah kolom is_printed.
     */
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Menambahkan kolom boolean dengan nilai default 'false'
            // Letakkan setelah kolom total_price agar struktur database rapi
            $table->boolean('is_printed')->default(false)->after('total_price');
        });
    }

    /**
     * Batalkan migration (menghapus kolom is_printed).
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn('is_printed');
        });
    }
};