<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('contact_enquiries', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->nullable();
            $t->string('email', 150)->nullable();
            $t->string('phone', 20)->nullable();
            $t->string('brand', 100)->nullable();
            $t->string('topic', 100)->nullable();
            $t->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();
            $t->text('message')->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_enquiries');
    }

};