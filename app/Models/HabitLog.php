<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabitLog extends Model
{
    protected $fillabe = [
        'user_id',
        'habit_id',
        'completed_at'
    ];
}
