<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\JobOpening;


class CarrierApplication extends Model
{
    use HasFactory;

     protected $table = 'carrier_applications';

   
    public $timestamps = false;

      protected $fillable = [
    'name',
    'email',
    'content',
    'description',
    'resume',
    'job_id',
    'status',
    'entry_date',
    'entry_by',
    'update_date',
    'update_by'
];

    public function job()
    {
      return $this->belongsTo(JobOpening::class, 'job_id');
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
