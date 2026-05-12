<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    protected $guarded = [];

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sourceCoa()
    {
        return $this->belongsTo(Coa::class, 'source_coa_id');
    }

    public function sourceBidang()
    {
        return $this->belongsTo(Bidang::class, 'source_bidang_id');
    }

    // Legacy
    public function coa()
    {
        return $this->belongsTo(Coa::class, 'source_coa_id');
    }
}
