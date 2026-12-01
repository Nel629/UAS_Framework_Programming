<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommended_animes', function (Blueprint $table) {
            $table->id();
            // ID anime di Kitsu. Unik: satu anime hanya boleh direkomendasikan satu kali.
            $table->unsignedBigInteger('kitsu_anime_id')->unique();
            $table->string('title', 150);
            $table->string('poster_url', 500)->nullable();
            $table->string('note', 500)->nullable();
            // Jika kategori dihapus, anime tetap ada (category_id menjadi NULL).
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommended_animes');
    }
};
