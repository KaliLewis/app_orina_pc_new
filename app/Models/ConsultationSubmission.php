<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationSubmission extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'active_matter' => 'boolean',
            'desired_start_date' => 'date',
        ];
    }
}
