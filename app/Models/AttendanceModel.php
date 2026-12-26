<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceModel extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    public $timestamps = false;

    protected $fillable = [
    'user_id',
    'photo',
    'attendance_date',
    'punch_in',
    'pause_time',
    'resume_time',
    'punch_out',
    'total_hours',
    'status'
];

// This is important so Carbon can treat these as Date objects automatically
protected $casts = [
    'punch_in' => 'datetime',
    'pause_time' => 'datetime',
    'resume_time' => 'datetime',
    'punch_out' => 'datetime',
];

    // Relationship: Get the user who owns this attendance
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
