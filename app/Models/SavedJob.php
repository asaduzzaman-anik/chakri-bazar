<?php

namespace App\Models;

use Database\Factories\SavedJobFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class SavedJob extends Model
{
    /** @use HasFactory<SavedJobFactory> */
    use HasFactory;

    protected $fillable = [
        'job_list_id',
        'user_id',
    ];

    public function jobList()
    {
        return $this->belongsTo(JobList::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  iterable<int>  $jobIds
     * @return Collection<int, int>
     */
    public static function idsForApplicant(?int $userId, iterable $jobIds = []): Collection
    {
        if (! $userId) {
            return collect();
        }

        $query = static::query()->where('user_id', $userId);

        $jobIds = collect($jobIds)->filter()->values();

        if ($jobIds->isNotEmpty()) {
            $query->whereIn('job_list_id', $jobIds);
        }

        return $query->pluck('job_list_id');
    }
}
