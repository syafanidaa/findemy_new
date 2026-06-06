<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'event';

    protected $guarded = ['id'];
    protected $casts = [
        'pasang_pengingat' => 'boolean'
    ];
}
