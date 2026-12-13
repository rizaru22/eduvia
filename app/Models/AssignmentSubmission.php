<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    protected $fillable = ['enrollment_id', 'assignment_id', 'submission_url', 'status', 'feedback', 'reviewed_by', 'reviewed_at'];
    protected function casts(): array { return ['reviewed_at' => 'datetime']; }
    public function enrollment(): BelongsTo { return $this->belongsTo(Enrollment::class); }
    public function assignment(): BelongsTo { return $this->belongsTo(CourseAssignment::class, 'assignment_id'); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
}
