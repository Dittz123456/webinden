<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galeries', function (Blueprint $table) {
            // Tambah kolom status jika belum ada
            if (!Schema::hasColumn('galeries', 'status')) {
                $table->string('status')->default('published')->after('deskripsi');
            }

            // Tambah kolom kategori_id jika belum ada
            if (!Schema::hasColumn('galeries', 'kategori_id')) {
                $table->foreignId('kategori_id')
                      ->nullable()
                      ->after('status')
                      ->constrained('kategoris')
                      ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('galeries', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn(['status', 'kategori_id']);
        });
    }
};
