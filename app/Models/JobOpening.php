<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\CarrierApplication;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOpening extends Model
{
     use HasFactory;

     use SoftDeletes;

     protected $table = 'job_opening';

    protected $dates = ['deleted_at'];

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'positions',
        'job_type',
        'category',
        'entery_date',
        'update_date',
        'entry_by',
        'update_by'
    ];

    public function applications()
    {
        return $this->hasMany(CarrierApplication::class, 'job_id');
    }

    public function creator()
{
    return $this->belongsTo(\App\Models\User::class, 'entry_by');
}

public function updater()
{
    return $this->belongsTo(\App\Models\User::class, 'update_by');
}
    
}
