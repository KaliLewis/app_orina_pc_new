<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super-admin';
    case Administrator = 'administrator';
    case Attorney = 'attorney';
    case ContentManager = 'content-manager';
    case IntakeManager = 'intake-manager';
    case Reviewer = 'reviewer';
}
