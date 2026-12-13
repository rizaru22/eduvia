<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    protected $fillable = ['enrollment_id', 'quiz_id', 'attempt_number', 'score', 'submitted_at'];
    protected function casts(): array { return ['submitted_at' => 'datetime']; }
    public function enrollment(): BelongsTo { return $this->belongsTo(Enrollment::class); }
    public function quiz(): BelongsTo { return $this->belongsTo(CourseQuiz::class, 'quiz_id'); }
    public function answers(): HasMany { return $this->hasMany(QuizAnswer::class, 'attempt_id'); }
}
