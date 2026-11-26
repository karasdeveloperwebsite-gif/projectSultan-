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
        // 1. Enhance pages table with CMS & Builder capabilities
        Schema::table('pages', function (Blueprint $table) {
            if (!Schema::hasColumn('pages', 'system_key')) {
                $table->string('system_key', 50)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('pages', 'show_in_nav')) {
                $table->boolean('show_in_nav')->default(false)->index()->after('status');
            }
            if (!Schema::hasColumn('pages', 'sort_order')) {
                $table->integer('sort_order')->default(0)->index()->after('show_in_nav');
            }
            if (!Schema::hasColumn('pages', 'slider_id')) {
                $table->foreignId('slider_id')->nullable()->constrained('sliders')->nullOnDelete()->after('sort_order');
            }
            if (!Schema::hasColumn('pages', 'show_slider')) {
                $table->boolean('show_slider')->default(false)->after('slider_id');
            }
        });

        // 2. Create dynamic page_sections table for the Page Builder
        if (!Schema::hasTable('page_sections')) {
            Schema::create('page_sections', function (Blueprint $table) {
                $table->id();
                $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
                $table->string('section_key', 100)->nullable();
                $table->string('type', 60)->default('custom_content')->index();

                $table->string('title_ar')->nullable();
                $table->string('title_en')->nullable();
                $table->string('subtitle_ar')->nullable();
                $table->string('subtitle_en')->nullable();

                $table->longText('content_ar')->nullable();
                $table->longText('content_en')->nullable();

                $table->json('configuration')->nullable();

                $table->boolean('is_active')->default(true)->index();
                $table->integer('sort_order')->default(0)->index();

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_sections');

        Schema::table('pages', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['show_slider', 'slider_id', 'sort_order', 'show_in_nav', 'system_key'] as $col) {
                if (Schema::hasColumn('pages', $col)) {
                    $columnsToDrop[] = $col;
                }
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
