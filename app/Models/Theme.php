<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Theme extends Model
{
    protected $fillable = ['name', 'description', 'phase_id', 'nombre'];

    public function phase(): BelongsTo
    {
        return $this->belongsTo(Phase::class);
    }
}
