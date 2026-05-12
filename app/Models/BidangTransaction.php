<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BidangTransaction extends Model
{
    protected $guarded = [];

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }
}
