<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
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
