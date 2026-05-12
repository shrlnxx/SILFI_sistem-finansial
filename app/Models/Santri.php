<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SyahriahCategory;

class Santri extends Model
{
    protected $guarded = [];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function syahriahNominal(): float
    {
        return SyahriahCategory::where('nama', $this->kategori_piutang)->value('nominal') ?? 0;
    }
}
