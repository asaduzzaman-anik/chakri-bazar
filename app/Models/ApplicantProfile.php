<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantProfile extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'skills',
        'experience',
        'education',
        'resume_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
