<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Employer = 'employer';
    case Applicant = 'applicant';
}
