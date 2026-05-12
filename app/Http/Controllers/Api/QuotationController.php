<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuotationRequest;
use App\Http\Resources\QuotationModelResource;
use App\Http\Resources\QuotationResource;
use App\Services\QuotationService;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function __construct(
        private readonly QuotationService $service
    ) { }

    public function quotation(QuotationRequest $request)
    {
        return new QuotationResource($this->service->getQuotationForRequest($request));
    }

    public function myQuotations(Request $request)
    {
        // This is just to get a list. Pagination is needed but just for demonstration i skipped
        return QuotationModelResource::collection(
            $this->service->getMyQuotations($request)
        );
    }

    public function list(Request $request)
    {
        // This is just to get a list. Pagination is needed but just for demonstration i skipped
        return QuotationModelResource::collection(
            $this->service->getForAdmin($request)
        );
    }
}
