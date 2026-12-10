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
        Schema::table('visitors', function (Blueprint $table) {
            if (!Schema::hasColumn('visitors', 'ai_source')) {
                $table->string('ai_source', 60)->nullable()->index()->after('referer');
            }
            if (!Schema::hasColumn('visitors', 'utm_source')) {
                $table->string('utm_source', 120)->nullable()->index()->after('ai_source');
            }
            if (!Schema::hasColumn('visitors', 'landing_url')) {
                $table->text('landing_url')->nullable()->after('utm_source');
            }
        });

        Schema::table('page_views', function (Blueprint $table) {
            if (!Schema::hasColumn('page_views', 'ai_source')) {
                $table->string('ai_source', 60)->nullable()->index()->after('referer');
            }
            if (!Schema::hasColumn('page_views', 'utm_source')) {
                $table->string('utm_source', 120)->nullable()->index()->after('ai_source');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            $cols = array_values(array_filter([
                Schema::hasColumn('visitors', 'ai_source') ? 'ai_source' : null,
                Schema::hasColumn('visitors', 'utm_source') ? 'utm_source' : null,
                Schema::hasColumn('visitors', 'landing_url') ? 'landing_url' : null,
            ]));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('page_views', function (Blueprint $table) {
            $cols = array_values(array_filter([
                Schema::hasColumn('page_views', 'ai_source') ? 'ai_source' : null,
                Schema::hasColumn('page_views', 'utm_source') ? 'utm_source' : null,
            ]));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
