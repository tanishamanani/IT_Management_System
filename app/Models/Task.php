<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Task extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'tasks';
   
    protected $fillable = [
        'title',
        'description',
        'deadline',
        'admin_id', 
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'deadline'      => 'datetime',
            'created_at'    => 'datetime',
            'updated_at'    => 'datetime',
        ];
    }


public function users()
{
    return $this->belongsToMany(User::class, 'task_user', 'task_id', 'user_id')
                ->withPivot('status', 'completed_at')
                ->withTimestamps();

    /*return $this->belongsToMany(User::class)
                ->withPivot('status', 'completed_at')
                ->withTimestamps();*/
}

}
