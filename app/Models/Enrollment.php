<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    protected $fillable = ['participant_id', 'session_id', 'study_notes', 'result', 'result_updated_by', 'result_updated_at'];

    protected function casts(): array { return ['result_updated_at' => 'datetime']; }

    public function participant(): BelongsTo { return $this->belongsTo(User::class, 'participant_id'); }
    public function session(): BelongsTo { return $this->belongsTo(CourseSession::class, 'session_id'); }
    public function materialProgress(): HasMany { return $this->hasMany(EnrollmentMaterialProgress::class); }
    public function quizAttempts(): HasMany { return $this->hasMany(QuizAttempt::class); }
    public function assignmentSubmissions(): HasMany { return $this->hasMany(AssignmentSubmission::class); }
    public function resultUpdater(): BelongsTo { return $this->belongsTo(User::class, 'result_updated_by'); }
}
