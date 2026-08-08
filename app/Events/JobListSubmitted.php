<?php

namespace App\Events;

use App\Models\JobList;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class JobListSubmitted
{
    use Dispatchable, SerializesModels;

    public function __construct(public JobList $job) {}
}
