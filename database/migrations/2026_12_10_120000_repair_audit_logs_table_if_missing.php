<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('user_name')->nullable();
                $table->string('role')->nullable();
                $table->string('action');
                $table->string('module');
                $table->unsignedBigInteger('record_id')->nullable();
                $table->text('description')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
                $table->index('action');
                $table->index('module');
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel agar data audit yang sudah tercatat tetap aman.
    }
};
