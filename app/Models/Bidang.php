<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    protected $guarded = [];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(BidangTransaction::class);
    }

    public function distributions()
    {
        return $this->hasMany(Distribution::class);
    }

    public function rabs()
    {
        return $this->hasMany(Rab::class);
    }

    public function outCoa()
    {
        return $this->belongsTo(Coa::class, 'out_coa_id');
    }

    public function inCoa()
    {
        return $this->belongsTo(Coa::class, 'in_coa_id');
    }
}
