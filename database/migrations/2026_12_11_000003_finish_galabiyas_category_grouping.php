<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $parentId = DB::table('categories')->where('slug_en', 'galabiyas')->value('id');
        if (! $parentId) {
            return;
        }

        // Match stable, admin-managed names as well as historical slug values.
        // The data audit found these two existing lines use descriptive slugs.
        DB::table('categories')
            ->whereNull('parent_id')
            ->where(function ($query) {
                $query->whereIn('name_en', ['Dishdasha', 'Egyptian Fabrics'])
                    ->orWhereIn('slug_en', ['Dishdasha', 'Egyptian Fabrics']);
            })
            ->where('id', '<>', $parentId)
            ->update(['parent_id' => $parentId, 'updated_at' => now()]);
    }

    public function down(): void
    {
        $parentId = DB::table('categories')->where('slug_en', 'galabiyas')->value('id');
        if (! $parentId) {
            return;
        }

        DB::table('categories')
            ->where('parent_id', $parentId)
            ->whereIn('name_en', ['Dishdasha', 'Egyptian Fabrics'])
            ->update(['parent_id' => null, 'updated_at' => now()]);
    }
};
