<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('type');                         // Anime | Manga | Light Novel
            $table->unsignedSmallInteger('year');
            $table->json('genres');
            $table->decimal('score', 3, 1)->default(0);     // 0.0 - 10.0
            $table->unsignedInteger('episodes')->nullable(); // khusus Anime
            $table->unsignedInteger('chapters')->nullable(); // khusus Manga
            $table->unsignedInteger('volumes')->nullable();  // Manga & Light Novel
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
