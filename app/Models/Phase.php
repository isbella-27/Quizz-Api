<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Phase extends Model
{
    protected $fillable = ['name', 'description', 'niveau'];

    public function themes(): HasMany
    {
        return $this->hasMany(Theme::class);
    }
}
