<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseAssignment extends Model
{
    protected $fillable = ['course_id', 'title', 'instructions'];

    protected static function booted(): void
    {
        static::created(fn (CourseAssignment $assignment) => CourseContent::syncItem('assignment', $assignment->id, $assignment->course_id));
        static::updated(function (CourseAssignment $assignment): void {
            if ($assignment->wasChanged('course_id')) CourseContent::syncItem('assignment', $assignment->id, $assignment->course_id);
        });
        static::deleted(fn (CourseAssignment $assignment) => CourseContent::removeItem('assignment', $assignment->id));
    }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function submissions(): HasMany { return $this->hasMany(AssignmentSubmission::class, 'assignment_id'); }
}
