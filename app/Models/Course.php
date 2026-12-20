<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    protected $fillable = ['teacher_id', 'title', 'slug', 'summary', 'description', 'cover_image'];

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null;
    }

    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    public function sessions(): HasMany { return $this->hasMany(CourseSession::class); }
    public function materials(): HasMany { return $this->hasMany(CourseMaterial::class); }
    public function quizzes(): HasMany { return $this->hasMany(CourseQuiz::class, 'course_id')->orderBy('id'); }
    public function assignments(): HasMany { return $this->hasMany(CourseAssignment::class, 'course_id')->orderBy('id'); }
    public function contents(): HasMany { return $this->hasMany(CourseContent::class, 'course_id')->orderBy('position')->orderBy('id'); }
}
