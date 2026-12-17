<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('gst_type')->nullable()->change();

            $table->decimal('cgst_rate', 5, 2)->nullable()->change();
            $table->decimal('sgst_rate', 5, 2)->nullable()->change();
            $table->decimal('igst_rate', 5, 2)->nullable()->change();

            $table->decimal('cgst_amount', 10, 2)->nullable()->change();
            $table->decimal('sgst_amount', 10, 2)->nullable()->change();
            $table->decimal('igst_amount', 10, 2)->nullable()->change();

            $table->boolean('tax_inclusive')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            //
        });
    }
};
