<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    protected $guarded = [];

    public function debitCoa()
    {
        return $this->belongsTo(Coa::class, 'debit_coa_id');
    }

    public function creditCoa()
    {
        return $this->belongsTo(Coa::class, 'credit_coa_id');
    }

    // Legacy relation
    public function coa()
    {
        return $this->belongsTo(Coa::class, 'debit_coa_id');
    }
}
