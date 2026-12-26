<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Holiday extends Model
{

    use HasFactory;

    protected $table = 'holidays';

    public $timestamps = false;

    protected $fillable = [
    'title', 
    'holiday_date', 
    'type', 
    'description',
    'created_at',
    'updated_at'
    ];


    // This helps the frontend decide if the holiday should be "faded"
    public function isPast(): bool
    {
        return Carbon::parse($this->date)->isPast();
    }
}
