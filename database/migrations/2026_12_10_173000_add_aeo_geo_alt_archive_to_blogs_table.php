<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE blogs MODIFY COLUMN status ENUM('published', 'draft', 'archived') NOT NULL DEFAULT 'draft'");
        }

        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'image_alt')) {
                $table->string('image_alt')->nullable()->after('image');
            }
            if (!Schema::hasColumn('blogs', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('blogs', 'aeo_direct_answer')) {
                $table->text('aeo_direct_answer')->nullable()->after('meta_keywords');
            }
            if (!Schema::hasColumn('blogs', 'aeo_key_takeaways')) {
                $table->text('aeo_key_takeaways')->nullable()->after('aeo_direct_answer');
            }
            if (!Schema::hasColumn('blogs', 'aeo_faqs')) {
                $table->json('aeo_faqs')->nullable()->after('aeo_key_takeaways');
            }
            if (!Schema::hasColumn('blogs', 'geo_target_area')) {
                $table->string('geo_target_area')->nullable()->after('aeo_faqs');
            }
            if (!Schema::hasColumn('blogs', 'geo_entities')) {
                $table->string('geo_entities')->nullable()->after('geo_target_area');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("UPDATE blogs SET status = 'draft' WHERE status = 'archived'");
            DB::statement("ALTER TABLE blogs MODIFY COLUMN status ENUM('published', 'draft') NOT NULL DEFAULT 'draft'");
        }

        Schema::table('blogs', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('blogs', 'image_alt') ? 'image_alt' : null,
                Schema::hasColumn('blogs', 'published_at') ? 'published_at' : null,
                Schema::hasColumn('blogs', 'aeo_direct_answer') ? 'aeo_direct_answer' : null,
                Schema::hasColumn('blogs', 'aeo_key_takeaways') ? 'aeo_key_takeaways' : null,
                Schema::hasColumn('blogs', 'aeo_faqs') ? 'aeo_faqs' : null,
                Schema::hasColumn('blogs', 'geo_target_area') ? 'geo_target_area' : null,
                Schema::hasColumn('blogs', 'geo_entities') ? 'geo_entities' : null,
            ]);

            if (!empty($columns)) {
                $table->dropColumn(array_values($columns));
            }
        });
    }
};
