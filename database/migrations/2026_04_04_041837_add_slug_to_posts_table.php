<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Post;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan kolom slug dulu (kalau belum ada)
        Schema::table('posts', function (Blueprint $table) {
            $table->string('slug')->nullable();
        });

        // Isi slug dari judul
        $posts = Post::all();

        foreach ($posts as $item) {
            $item->slug = Str::slug($item->judul);
            $item->saveQuietly();
        }
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
