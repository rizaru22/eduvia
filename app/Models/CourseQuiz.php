<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseQuiz extends Model
{
    protected $fillable = ['course_id', 'title', 'instructions'];

    protected static function booted(): void
    {
        static::created(fn (CourseQuiz $quiz) => CourseContent::syncItem('quiz', $quiz->id, $quiz->course_id));
        static::updated(function (CourseQuiz $quiz): void {
            if ($quiz->wasChanged('course_id')) CourseContent::syncItem('quiz', $quiz->id, $quiz->course_id);
        });
        static::deleted(fn (CourseQuiz $quiz) => CourseContent::removeItem('quiz', $quiz->id));
    }

    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function questions(): HasMany { return $this->hasMany(QuizQuestion::class, 'quiz_id')->orderBy('position'); }
    public function attempts(): HasMany { return $this->hasMany(QuizAttempt::class, 'quiz_id'); }
}
