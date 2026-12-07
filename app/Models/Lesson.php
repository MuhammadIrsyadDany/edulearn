<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Lesson extends Model
{
    use HasFactory;

    public const VIDEO_PENDING = 'pending';
    public const VIDEO_UPLOADING = 'uploading';
    public const VIDEO_READY = 'ready';
    public const VIDEO_FAILED = 'failed';

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'sort_order',
        'duration_minutes',
        'video_path',
        'video_original_name',
        'video_mime',
        'video_size',
        'video_status',
        'video_error',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'duration_minutes' => 'integer',
            'video_size' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function isVideoReady(): bool
    {
        return $this->video_status === self::VIDEO_READY
            && ! empty($this->video_path)
            && Storage::disk('local')->exists($this->video_path);
    }

    public function getFormattedSizeAttribute(): ?string
    {
        if (! $this->video_size) {
            return null;
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = (float) $this->video_size;
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, 1).' '.$units[$unitIndex];
    }
}
