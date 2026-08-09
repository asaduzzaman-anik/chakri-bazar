<?php

namespace App\Models;

use Database\Factories\ApplicantProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantProfile extends Model
{
    /** @use HasFactory<ApplicantProfileFactory> */
    use HasFactory;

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
