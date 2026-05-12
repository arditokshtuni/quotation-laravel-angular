<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'currency',
])]
class Currency extends Model
{
    public $timestamps = false;

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }
}
