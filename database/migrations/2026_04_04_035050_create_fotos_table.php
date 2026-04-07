<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('fotos', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('gambar');
        $table->text('deskripsi')->nullable();
        $table->foreignId('galeri_id')->nullable()->constrained('galeries')->onDelete('set null');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};
