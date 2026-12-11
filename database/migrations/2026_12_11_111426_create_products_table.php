<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curtain_model_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('pricing_method');
            $table->unsignedBigInteger('unit_price_cents');
            $table->unsignedInteger('min_width_cm')->default(50);
            $table->unsignedInteger('max_width_cm')->default(600);
            $table->unsignedInteger('min_height_cm')->default(50);
            $table->unsignedInteger('max_height_cm')->default(600);
            $table->unsignedBigInteger('installation_price_cents')->nullable();
            $table->unsignedBigInteger('technical_visit_price_cents')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
