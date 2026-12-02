<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChesedShift extends Model
{
    protected $table = 'chesed_shifts';

    protected $fillable = ['volunteer', 'shift_on', 'duty', 'shul_name', 'confirmed', 'hours', 'note'];

    protected $casts = ['shift_on' => 'date', 'confirmed' => 'boolean'];
}
