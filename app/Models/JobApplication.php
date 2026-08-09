<?php

namespace App\Models;

use Database\Factories\JobApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    /** @use HasFactory<JobApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'job_list_id',
        'user_id',
        'resume_path',
        'cover_letter',
        'status',
    ];

    public function jobList()
    {
        return $this->belongsTo(JobList::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
