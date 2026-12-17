<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // one row per single-record section (heading, video banner, handcrafted...)
        Schema::create('home_sections', function (Blueprint $t) {
            $t->id();
            $t->string('key', 40)->unique();
            $t->string('eyebrow', 150)->nullable();
            $t->string('title', 200)->nullable();
            $t->string('highlight', 150)->nullable();
            $t->text('description')->nullable();
            $t->string('tag', 200)->nullable();
            $t->string('image')->nullable();
            $t->string('image_2')->nullable();
            $t->string('video')->nullable();
            $t->string('button_text', 60)->nullable();
            $t->string('button_url')->nullable();
            $t->string('button_2_text', 60)->nullable();
            $t->string('button_2_url')->nullable();
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        // repeated cards: brand panels, offers, price coins, craft items, why-us cards, instagram tiles
        Schema::create('home_items', function (Blueprint $t) {
            $t->id();
            $t->string('section', 40)->index();
            $t->string('label', 150)->nullable();
            $t->string('title', 200)->nullable();
            $t->text('text')->nullable();
            $t->string('icon', 60)->nullable();
            $t->string('image')->nullable();
            $t->string('button_text', 60)->nullable();
            $t->string('url')->nullable();
            $t->unsignedInteger('value')->nullable();
            $t->unsignedBigInteger('coupon_id')->nullable();
            $t->unsignedBigInteger('brand_id')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('status')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_items');
        Schema::dropIfExists('home_sections');
    }
};