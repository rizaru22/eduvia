<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseMaterial extends Model
{
    protected $fillable = ['course_id', 'title', 'content_type', 'content', 'provider', 'embed_url'];

    protected static function booted(): void
    {
        static::created(fn (CourseMaterial $material) => CourseContent::syncItem('material', $material->id, $material->course_id));
        static::updated(function (CourseMaterial $material): void {
            if ($material->wasChanged('course_id')) CourseContent::syncItem('material', $material->id, $material->course_id);
        });
        static::deleted(function (CourseMaterial $material): void {
            CourseContent::removeItem('material', $material->id);
            preg_match_all('~(?:/storage|storage)/course-materials/([^"\\s<>]+)~', $material->content ?? '', $matches);
            $paths = array_values(array_unique(array_map(fn (string $file) => 'course-materials/'.$file, $matches[1] ?? [])));
            Storage::disk('public')->delete(array_filter($paths, fn (string $path) => Str::startsWith($path, 'course-materials/') && ! str_contains($path, '..')));
        });
    }

    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function progressRecords(): HasMany { return $this->hasMany(EnrollmentMaterialProgress::class); }
}
