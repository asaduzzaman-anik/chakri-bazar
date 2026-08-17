<?php

namespace App\Models;

use App\Enums\JobStatus;
use Database\Factories\JobListFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobList extends Model
{
    /** @use HasFactory<JobListFactory> */
    use HasFactory;

    protected $fillable = [
        'company_id',
        'category_id',
        'title',
        'slug',
        'description',
        'responsibilities',
        'requirements',
        'location',
        'job_type',
        'salary_range',
        'experience',
        'deadline',
        'status',
        'is_featured',
        'featured_until',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'is_featured' => 'boolean',
            'featured_until' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function savedJobs()
    {
        return $this->hasMany(SavedJob::class);
    }

    public function isCurrentlyFeatured(): bool
    {
        if (! $this->is_featured || $this->status !== JobStatus::Active->value) {
            return false;
        }

        return $this->featured_until === null || $this->featured_until->isFuture();
    }

    public function hasDeadlinePassed(): bool
    {
        return $this->deadline !== null
            && $this->deadline->copy()->endOfDay()->isPast();
    }

    public function isDeadlineApproaching(int $withinDays = 3): bool
    {
        if ($this->deadline === null || $this->hasDeadlinePassed()) {
            return false;
        }

        return $this->deadline->lte(now()->addDays($withinDays)->startOfDay());
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', JobStatus::Active->value);
    }

    public function scopeCurrentlyFeatured(Builder $query): Builder
    {
        return $query->active()
            ->where('is_featured', true)
            ->where(function (Builder $featuredQuery) {
                $featuredQuery->whereNull('featured_until')
                    ->orWhere('featured_until', '>', now());
            });
    }

    public function scopeOrderedForDiscovery(Builder $query): Builder
    {
        return $query
            ->orderByRaw('CASE WHEN is_featured = 1 AND (featured_until IS NULL OR featured_until > ?) THEN 0 ELSE 1 END', [now()])
            ->latest();
    }
}
