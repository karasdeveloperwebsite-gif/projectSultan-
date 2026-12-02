<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->string('media_type', 30)->default('screenshot');
            $table->string('social_platform', 50)->nullable();
            $table->string('source_url', 500)->nullable();
            $table->string('video_url', 500)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();

            $table->index(['is_active', 'is_featured', 'sort_order'], 'customer_reviews_active_featured_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_reviews');
    }
};
