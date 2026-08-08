<?php

namespace App\Events;

use App\Models\JobApplication;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class JobApplicationStatusChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public JobApplication $application,
        public string $previousStatus,
    ) {}
}
