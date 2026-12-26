<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class LeaveModel extends Model
{
     use HasFactory;

    protected $table = 'leaves';

    public $timestamps = false;

    //const CREATED_AT = 'leave_date';

    protected $fillable = [
    'user_id',
    'message',
    'type',
    'leave_date',
    'photo',
    'frequency',
    'start_date',
    'end_date',
    'status',
    'approved_by'
];

// This is important so Carbon can treat these as Date objects automatically
protected $casts = [
    'leave_date' => 'datetime',
];

    // Relationship: Get the user who owns this attendance
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
