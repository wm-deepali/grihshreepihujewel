<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        // one row per About page section (banner, story, who, believe ...)
        Schema::create('about_sections', function (Blueprint $t) {
            $t->id();
            $t->string('key', 50)->unique();            // banner, story, who, believe, journey, experience, lifestyle, cta
            $t->string('eyebrow', 150)->nullable();     // small line above the heading
            $t->string('title', 255)->nullable();       // heading (plain part)
            $t->string('highlight', 255)->nullable();   // heading part shown in <span>
            $t->text('description')->nullable();        // short intro under the heading
            $t->text('body')->nullable();               // long text, paragraphs split by a blank line
            $t->string('image', 255)->nullable();
            $t->string('image2', 255)->nullable();
            $t->string('button_1_text', 100)->nullable();
            $t->string('button_1_url', 255)->nullable();
            $t->string('button_2_text', 100)->nullable();
            $t->string('button_2_url', 255)->nullable();
            $t->json('items')->nullable();              // repeated entries (stats, cards, steps, tiles)
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('status')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }

};