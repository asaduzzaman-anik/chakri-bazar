<?php

namespace App\Enums;

enum JobStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Rejected = 'rejected';
    case Closed = 'closed';
}
