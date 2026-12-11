<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_colors', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar', 100);
            $table->string('name_en', 100);
            $table->char('hex', 7);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->index(['sort_order', 'id']);
        });

        Schema::create('product_color_product', function (Blueprint $table) {
            $table->foreignId('product_color_id')->constrained('product_colors')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->primary(['product_color_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_color_product');
        Schema::dropIfExists('product_colors');
    }
};
