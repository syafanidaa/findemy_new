<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $guarded = ['id'];
    protected $casts = [
        'pasang_pengingat' => 'boolean'
    ];
}
