<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $guarded = ['id'];

    public function rekening()
    {
        return $this->belongsTo(Rekening::class, 'rekening_id', 'id')->withTrashed();
    }
}
