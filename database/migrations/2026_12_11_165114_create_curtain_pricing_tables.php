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
        Schema::create('curtain_pricing_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('inversion_height_limit_cm');
            $table->unsignedInteger('inversion_margin_cm');
            $table->unsignedInteger('cut_margin_cm');
            $table->unsignedInteger('useful_part_width_cm');
            $table->unsignedInteger('max_single_rod_cm');
            $table->unsignedInteger('long_rod_segments');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('fabrics', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('linings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('material_combinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curtain_pricing_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fabric_id')->constrained()->restrictOnDelete();
            $table->foreignId('lining_id')->nullable()->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('price_per_meter_cents');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pleat_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curtain_pricing_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('inversion_multiplier');
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('part_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pleat_option_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('min_width_cm');
            $table->unsignedInteger('max_width_cm');
            $table->unsignedInteger('parts');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rod_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curtain_pricing_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rod_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rod_option_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('length_cm');
            $table->unsignedBigInteger('price_cents');
            $table->boolean('is_selectable')->default(true);
            $table->timestamps();
            $table->unique(['rod_option_id', 'length_cm']);
        });

        Schema::create('installation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curtain_pricing_profile_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('min_width_cm');
            $table->unsignedInteger('max_width_cm');
            $table->unsignedInteger('min_height_cm');
            $table->unsignedInteger('max_height_cm');
            $table->unsignedBigInteger('price_cents');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installation_rules');
        Schema::dropIfExists('rod_prices');
        Schema::dropIfExists('rod_options');
        Schema::dropIfExists('part_rules');
        Schema::dropIfExists('pleat_options');
        Schema::dropIfExists('material_combinations');
        Schema::dropIfExists('linings');
        Schema::dropIfExists('fabrics');
        Schema::dropIfExists('curtain_pricing_profiles');
    }
};
