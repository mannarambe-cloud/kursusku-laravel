<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {

            if (!Schema::hasColumn('courses', 'cover_image')) {
                $table->string('cover_image')->nullable();
            }

            if (!Schema::hasColumn('courses', 'icon_image')) {
                $table->string('icon_image')->nullable();
            }

            if (!Schema::hasColumn('courses', 'intro_video')) {
                $table->string('intro_video')->nullable();
            }

        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {

            if (Schema::hasColumn('courses', 'cover_image')) {
                $table->dropColumn('cover_image');
            }

            if (Schema::hasColumn('courses', 'icon_image')) {
                $table->dropColumn('icon_image');
            }

            if (Schema::hasColumn('courses', 'intro_video')) {
                $table->dropColumn('intro_video');
            }

        });
    }
};