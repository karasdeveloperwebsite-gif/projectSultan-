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
        Schema::table('sliders', function (Blueprint $table) {
            if (! Schema::hasColumn('sliders', 'page_key')) {
                $table->string('page_key', 100)->default('home')->after('id')->index();
            }

            if (! Schema::hasColumn('sliders', 'description_ar')) {
                $table->text('description_ar')->nullable()->after('subtitle_en');
            }

            if (! Schema::hasColumn('sliders', 'description_en')) {
                $table->text('description_en')->nullable()->after('description_ar');
            }

            $table->index(['page_key', 'is_active', 'sort_order'], 'sliders_page_active_order_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            $table->dropIndex('sliders_page_active_order_index');

            $columnsToDrop = [];
            foreach (['description_en', 'description_ar', 'page_key'] as $col) {
                if (Schema::hasColumn('sliders', $col)) {
                    $columnsToDrop[] = $col;
                }
            }

            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
