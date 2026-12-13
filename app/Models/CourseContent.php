<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseContent extends Model
{
    protected $fillable = ['course_id', 'item_type', 'item_id', 'position'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function item(): ?Model
    {
        if (array_key_exists('resolvedItem', $this->relations)) {
            return $this->getRelation('resolvedItem');
        }

        $class = match ($this->item_type) {
            'material' => CourseMaterial::class,
            'quiz' => CourseQuiz::class,
            'assignment' => CourseAssignment::class,
            default => null,
        };

        return $this->setRelation('resolvedItem', $class ? $class::query()->find($this->item_id) : null)->getRelation('resolvedItem');
    }

    public static function syncItem(string $type, int $itemId, int $courseId): void
    {
        $record = static::where('item_type', $type)->where('item_id', $itemId)->first();

        if ($record && $record->course_id === $courseId) {
            return;
        }

        $position = (int) (static::where('course_id', $courseId)->max('position') ?? -1) + 1;

        if ($record) {
            $record->update(['course_id' => $courseId, 'position' => $position]);
            return;
        }

        static::create(['course_id' => $courseId, 'item_type' => $type, 'item_id' => $itemId, 'position' => $position]);
    }

    public static function removeItem(string $type, int $itemId): void
    {
        static::where('item_type', $type)->where('item_id', $itemId)->delete();
    }
}
