<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_materials', function (Blueprint $table) {
            $table->string('content_type', 20)->default('video');
            $table->longText('content')->nullable();
            $table->string('provider', 20)->nullable()->change();
            $table->text('embed_url')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('course_materials')->whereNotNull('content')->exists()) {
            throw new RuntimeException('Cannot roll back material content while rich text materials exist.');
        }

        Schema::table('course_materials', function (Blueprint $table) {
            $table->dropColumn(['content_type', 'content']);
            $table->string('provider', 20)->nullable(false)->change();
            $table->text('embed_url')->nullable(false)->change();
        });
    }
};


