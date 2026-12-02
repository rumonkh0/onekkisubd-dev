<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Expand banners.link from VARCHAR(255) to TEXT so long URLs (encoded slugs / query strings) save cleanly.
     */
    public function up(): void
    {
        if (!Schema::hasTable('banners') || !Schema::hasColumn('banners', 'link')) {
            return;
        }

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `banners` MODIFY `link` TEXT NOT NULL');
        } else {
            Schema::table('banners', function (Blueprint $table) {
                $table->text('link')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep TEXT on rollback if any existing link exceeds 255 characters to avoid data truncation.
        if (!Schema::hasTable('banners') || !Schema::hasColumn('banners', 'link')) {
            return;
        }

        $maxLength = (int) DB::table('banners')->selectRaw('MAX(CHAR_LENGTH(link)) as max_len')->value('max_len');
        if ($maxLength > 255) {
            return;
        }

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `banners` MODIFY `link` VARCHAR(255) NOT NULL');
        } else {
            Schema::table('banners', function (Blueprint $table) {
                $table->string('link', 255)->change();
            });
        }
    }
};
