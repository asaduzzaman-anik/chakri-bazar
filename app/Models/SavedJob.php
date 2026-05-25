<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedJob extends Model
{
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
}
