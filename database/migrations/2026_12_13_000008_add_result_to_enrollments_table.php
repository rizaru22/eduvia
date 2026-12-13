<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->string('result', 20)->nullable();
            $table->foreignId('result_updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('result_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['result_updated_by']);
            $table->dropColumn(['result', 'result_updated_by', 'result_updated_at']);
        });
    }
};
