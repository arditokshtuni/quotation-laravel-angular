<?php

namespace App\Services;

use App\Http\Requests\QuotationRequest;
use App\Models\AgeLoad;
use App\Models\Currency;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class QuotationService {

    public function getQuotationForRequest(QuotationRequest $request): Quotation|Builder
    {
        $ageLoads = $this->checkAges($request->input('age'));
        $currency = Currency::query()
            ->where('currency', $request->input('currency_id'))
            ->firstOrFail();

        $startDate = Carbon::createFromFormat('Y-m-d', $request->input('start_date'));
        $endDate = Carbon::createFromFormat('Y-m-d', $request->input('end_date'));

        // This is inclusive thats why we add +1 in the end
        $days = $endDate->diffInDays($startDate, true) + 1;

        $quotation = Quotation::create([
            'user_id' => $request->user()->id,
            'currency_id' => $currency->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        foreach ($ageLoads as $ageLoad) {
             QuotationItem::create([
                'quotation_id' => $quotation->id,
                'age_load_id' => $ageLoad->id,
                'total' => $this->calculateQuoteForAgeLoad($ageLoad, $days),
            ]);
        }

        return $quotation->refresh();
    }

    public function getMyQuotations(Request $request): Collection
    {
        return Quotation::query()
            ->where('user_id', $request->user()->id)
            ->get();
    }

    public function getForAdmin(Request $request): LengthAwarePaginator
    {
        // Simple API for now, but can be used to search and filter later
        $perPage = $request->input('per_page', 20);

        return Quotation::query()
            ->paginate($perPage);
    }

    private function calculateQuoteForAgeLoad(
        AgeLoad $ageLoad,
        int $days
    ): float
    {
        $fixedRate = config('quotation.fixed_rate', 3);
        return $ageLoad->load_value * $fixedRate * $days;
    }

    /**
     * @param string $ages
     * @return Collection<AgeLoad>
     */
    private function checkAges(string $ages): Collection
    {
        $ages = explode(',', $ages);
        if (count($ages) > AgeLoad::MAX_AGES_LIST_CHECK) {
            throw ValidationException::withMessages([
                'age' => [__('messages.max_ages_list', ['max_ages_list' => AgeLoad::MAX_AGES_LIST_CHECK])],
            ]);
        }

        $ageLoads = collect();
        foreach ($ages as $age) {
            $age = (int) $age;

            // BLOCK1: This part is blocking the wrong input (or not handled cases)
            // If the business logic is to skip on wrong age-s and run on the correct one's this is not needed.
            if ($age < AgeLoad::MIN_AGE || $age > AgeLoad::MAX_AGE) {
                throw ValidationException::withMessages([
                    'age' => [__('messages.ages_are_invalid')],
                ]);
            }

            // We supouse that AgeLoad is filled with correct data at this point and there are no overlaps
            $ageLoad = AgeLoad::query()
                ->where('min_age', '<=', $age)
                ->where('max_age', '>=', $age)
                ->first();

            if (!$ageLoad) {
                // We may abort at this point since the request is not valid
                continue;
            }

            $ageLoads->push($ageLoad);
        }

        // BLOCK2: While this is a safe check and will allow valid inputs to run for the quotation
        // and skip the invalid ages
        // Depending on the case we need either BLOCK1 or BLOCK2
        // I am leaving both cases just for testing purpose
        if ($ageLoads->count() === 0) {
            throw ValidationException::withMessages([
                'age' => [__('messages.ages_are_invalid')],
            ]);
        }

        return $ageLoads;
    }
}
