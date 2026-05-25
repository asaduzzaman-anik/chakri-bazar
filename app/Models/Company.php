<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'logo',
        'website',
        'location',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jobLists()
    {
        return $this->hasMany(JobList::class);
    }
}
