<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolActivity extends Model
{
    protected $fillable = [
        'type',
        'title',
        'description',
        'image',
        'activity_date',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];
}
