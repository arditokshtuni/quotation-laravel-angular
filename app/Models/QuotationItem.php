<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'quotation_id',
    'age_load_id',
    'total',
])]
class QuotationItem extends Model
{
    protected function casts()
    {
        return [
            'total' => 'decimal:2',
        ];
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function ageLoad(): BelongsTo
    {
        return $this->belongsTo(AgeLoad::class);
    }
}
