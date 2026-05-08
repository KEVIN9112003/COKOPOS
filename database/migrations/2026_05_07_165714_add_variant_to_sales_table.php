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
        Schema::table('sales', function (Blueprint $table) {
            // Menambahkan kolom variant (Ice/Hot) setelah kolom qty
            // nullable() digunakan karena makanan tidak punya varian
            $table->string('variant')->nullable()->after('qty');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Menghapus kolom variant jika migrasi di-rollback
            $table->dropColumn('variant');
        });
    }
};