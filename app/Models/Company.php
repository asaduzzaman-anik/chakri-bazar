<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory;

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
