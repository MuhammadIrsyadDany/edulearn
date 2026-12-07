<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public const COVER_THEMES = [
        'indigo' => [
            'label' => 'Deep Indigo',
            'gradient' => 'from-[#3B2A82] via-[#4F3BB5] to-[#1E164B]',
        ],
        'coral' => [
            'label' => 'Crimson Coral',
            'gradient' => 'from-[#9A2543] via-[#C43B5A] to-[#4A1221]',
        ],
        'emerald' => [
            'label' => 'Forest Emerald',
            'gradient' => 'from-[#145349] via-[#1E7B6A] to-[#0B2D28]',
        ],
        'amber' => [
            'label' => 'Sunset Amber',
            'gradient' => 'from-[#92400E] via-[#D97706] to-[#451A03]',
        ],
        'slate' => [
            'label' => 'Midnight Slate',
            'gradient' => 'from-[#1E293B] via-[#334155] to-[#0F172A]',
        ],
    ];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'instructor_name',
        'instructor_handle',
        'category',
        'cover_theme',
        'status',
        'created_by',
    ];

    protected static function booted(): void
    {
        static::creating(function (Course $course): void {
            if (empty($course->slug)) {
                $course->slug = static::generateUniqueSlug($course->title);
            }
        });
    }

    public static function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'course';
        $slug = $base;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function getGradientClassAttribute(): string
    {
        return self::COVER_THEMES[$this->cover_theme]['gradient']
            ?? self::COVER_THEMES['indigo']['gradient'];
    }

    public function getTotalDurationMinutesAttribute(): int
    {
        return (int) $this->lessons->sum('duration_minutes');
    }
}
