<?php

namespace App\Http\Resources;

use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Quotation
 */
class QuotationModelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'quotation_id' => $this->id,
            'currency_id' => $this->currency?->currency,
            'total' => $this->total,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'items' => QuotationItemResource::collection(
                $this->whenLoaded('items')
            ),
        ];
    }
}
