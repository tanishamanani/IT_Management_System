<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use app\Models\AttendanceModel;
use App\Models\Task;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected $table = 'users';
   
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', 
        'status',
        'mobile_no', 
        'designation',
        'entry_date', 
        'update_date',
        'entry_by',
        'update_by'
    ];

   
    protected $hidden = [
        'password',
        'remember_token',
    ];

   public function tasks()
{
    // Table name: task_user
    // Foreign key on pivot: user_id
    // Related key on pivot: task_id
    return $this->belongsToMany(Task::class, 'task_user', 'user_id', 'task_id')
                ->withPivot('status', 'completed_at')
                ->withTimestamps();

    /*return $this->belongsToMany(Task::class)
                ->withPivot('status', 'completed_at')
                ->withTimestamps();*/
}
}
