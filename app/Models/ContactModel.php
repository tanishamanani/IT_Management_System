<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactModel extends Model
{
     use HasFactory;

     protected $table='contact';

     public $timestamps = false;

     protected $fillable = [
        'name',
        'email',
        'subject',
        'message'
     ];
}
