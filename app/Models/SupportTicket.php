<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class SupportTicket extends Model
{
    use HasFactory;

    protected $table = 'support_ticket';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'phone_no',
        'support_type',
        'new_feature_description',
        'issue_decription',
        'image',
        'status',
    ];
}
