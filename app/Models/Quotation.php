<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'currency_id',
    'start_date',
    'end_date',
])]
class Quotation extends Model
{
    // Always load items as the total depends on the items
    protected $with = [
        'items'
    ];

    protected $appends = [
        'total',
    ];

    protected function casts()
    {
        return [
            'total' => 'decimal:2',
        ];
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }

    protected function total(): Attribute
    {
        return Attribute::make(
            get: fn () => (float) number_format($this->items()->sum('total'), 2),
        );
    }
}
