<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpmDetail extends Model
{
    protected $fillable = [
        'spm_id',
        'item',
        'nominal'
    ];

    public function spm(): BelongsTo
    {
        return $this->belongsTo(Spm::class);
    }

    public function details()
    {
        return $this->hasmany(SpmDetail::class);
    }
}