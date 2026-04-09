<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galeries', function (Blueprint $table) {
            if (!Schema::hasColumn('galeries', 'judul')) {
                $table->string('judul');
            }
            if (!Schema::hasColumn('galeries', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (!Schema::hasColumn('galeries', 'status')) {
                $table->enum('status', ['published', 'draft'])->default('draft');
            }
            if (!Schema::hasColumn('galeries', 'kategori_id')) {
                $table->foreignId('kategori_id')->nullable()->constrained('kategoris')->nullOnDelete();
            }
            if (!Schema::hasColumn('galeries', 'post_id')) {
                $table->foreignId('post_id')->nullable()->constrained('posts')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('galeries', function (Blueprint $table) {
            if (Schema::hasColumn('galeries', 'kategori_id')) {
                $table->dropForeign(['kategori_id']);
            }
            if (Schema::hasColumn('galeries', 'post_id')) {
                $table->dropForeign(['post_id']);
            }
            $table->dropColumn(array_filter([
                Schema::hasColumn('galeries', 'judul') ? 'judul' : null,
                Schema::hasColumn('galeries', 'deskripsi') ? 'deskripsi' : null,
                Schema::hasColumn('galeries', 'status') ? 'status' : null,
                Schema::hasColumn('galeries', 'kategori_id') ? 'kategori_id' : null,
                Schema::hasColumn('galeries', 'post_id') ? 'post_id' : null,
            ]));
        });
    }
};
