<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes; // ✅ Enables soft delete functionality

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'poster',
        'email_sent',
        'created_by',
    ];

    protected $dates = ['event_date', 'start_time', 'end_time', 'deleted_at']; // ✅ Optional but useful

    // Optional: Relationship to the user (staff)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
