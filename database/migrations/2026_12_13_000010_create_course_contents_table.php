<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('item_type', 24);
            $table->unsignedBigInteger('item_id');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
            $table->unique(['item_type', 'item_id'], 'course_contents_item_unique');
            $table->index(['course_id', 'position'], 'course_contents_course_position_index');
        });

        $positions = [];
        $now = now()->toDateTimeString();

        foreach ([
            'material' => 'course_materials',
            'quiz' => 'course_quizzes',
            'assignment' => 'course_assignments',
        ] as $type => $table) {
            foreach (DB::table($table)->orderBy('id')->get(['id', 'course_id']) as $item) {
                $position = $positions[$item->course_id] ?? 0;
                DB::table('course_contents')->insert([
                    'course_id' => $item->course_id,
                    'item_type' => $type,
                    'item_id' => $item->id,
                    'position' => $position,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $positions[$item->course_id] = $position + 1;
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_contents');
    }
};
