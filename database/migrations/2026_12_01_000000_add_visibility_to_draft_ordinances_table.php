<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ordinance_draft') && ! Schema::hasColumn('ordinance_draft', 'is_visible')) {
            Schema::table('ordinance_draft', function (Blueprint $table) {
                $table->boolean('is_visible')->default(true);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ordinance_draft') && Schema::hasColumn('ordinance_draft', 'is_visible')) {
            Schema::table('ordinance_draft', function (Blueprint $table) {
                $table->dropColumn('is_visible');
            });
        }
    }
};
