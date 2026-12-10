<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('courses')) return;

        $addCover = !Schema::hasColumn('courses', 'cover_image');
        $addIcon = !Schema::hasColumn('courses', 'icon_image');
        $addVideo = !Schema::hasColumn('courses', 'intro_video');

        if ($addCover || $addIcon || $addVideo) {
            Schema::table('courses', function (Blueprint $table) use ($addCover, $addIcon, $addVideo) {
                if ($addCover) $table->string('cover_image')->nullable();
                if ($addIcon) $table->string('icon_image')->nullable();
                if ($addVideo) $table->string('intro_video')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('courses')) return;
        $drop = collect(['cover_image', 'icon_image', 'intro_video'])
            ->filter(fn ($column) => Schema::hasColumn('courses', $column))->values()->all();
        if ($drop) Schema::table('courses', fn (Blueprint $table) => $table->dropColumn($drop));
    }
};
