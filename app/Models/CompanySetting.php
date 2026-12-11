<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'social_links' => 'array',
        'stats' => 'array',
    ];
}
