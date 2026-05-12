<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'min_age',
    'max_age',
    'load_value',
])]
class AgeLoad extends Model
{
    public const MIN_AGE = 18;
    public const MAX_AGE = 70;
    public const MAX_AGES_LIST_CHECK = 20;

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }
}
