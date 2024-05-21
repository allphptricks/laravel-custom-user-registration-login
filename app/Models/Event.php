<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'ev_name',
        'ev_desc',
        'ev_end_date',
        'ev_start_date',
        'image_poster',
    ];
}
