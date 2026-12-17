<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $table = 'school_profiles';

    protected $fillable = [
        'school_name',
        'npsn',
        'accreditation',
        'status',
        'principal_name',
        'principal_nip',
        'principal_photo',
        'welcome_speech',
        'vision',
        'mission',
        'history',
        'address',
        'phone',
        'whatsapp',
        'email',
        'maps_embed',
        'facebook',
        'instagram',
        'youtube',
        'tiktok',
        'facilities',
        'student_count',
        'teacher_count',
        'class_count',
        'accreditation_score',
    ];

    protected $casts = [
        'facilities' => 'array',
        'student_count' => 'integer',
        'teacher_count' => 'integer',
        'class_count' => 'integer',
        'accreditation_score' => 'integer',
    ];
}
