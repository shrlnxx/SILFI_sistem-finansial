<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionRule extends Model
{
    protected $guarded = [];

    public function sourceBidang()
    {
        return $this->belongsTo(Bidang::class, 'source_bidang_id');
    }

    public function targetBidang()
    {
        return $this->belongsTo(Bidang::class, 'target_bidang_id');
    }
}
