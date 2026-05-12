<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coa()
    {
        return $this->belongsTo(Coa::class);
    }

    public function kasCoa()
    {
        return $this->belongsTo(Coa::class, 'kas_coa_id');
    }
}
