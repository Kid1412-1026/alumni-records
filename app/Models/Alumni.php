<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Alumni extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'matric_number',
        'personal_email',
        'phone',
        'degree',
        'intake_year',
        'current_employed_pose',
        'current_company',
        'company_location',
        'job_description',
        'salary',
        'social_media',
        'image',
    ];

    // Relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
