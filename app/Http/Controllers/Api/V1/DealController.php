<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Controllers\Controller;
use App\Http\Requests\Deal\StoreDealRequest;
use App\Http\Requests\Deal\UpdateDealRequest;
use App\Http\Resources\DealResource;
use App\Models\Deal;
use App\Services\DealService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DealController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected DealService $dealService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Deal::class);

        $deals = $this->dealService->list(
            $this->filters($request, ['search', 'stage', 'owner_id', 'customer_id', 'company_id', 'closing_from', 'closing_to', 'sort', 'direction']),
            $this->perPage($request)
        );

        return DealResource::collection($deals);
    }

    public function store(StoreDealRequest $request): JsonResponse
    {
        $this->authorize('create', Deal::class);

        $deal = $this->dealService->create($request->validated());

        return response()->json([
            'message' => 'Deal created successfully.',
            'data' => new DealResource($deal->load(['customer:id,name', 'company:id,name', 'owner:id,name'])),
        ], 201);
    }

    public function show(Deal $deal): DealResource
    {
        $this->authorize('view', $deal);

        $deal->load(['customer:id,name', 'company:id,name', 'owner:id,name', 'lead:id,title']);

        return new DealResource($deal);
    }

    public function update(UpdateDealRequest $request, Deal $deal): JsonResponse
    {
        $this->authorize('update', $deal);

        $updated = $this->dealService->update($deal, $request->validated());

        return response()->json([
            'message' => 'Deal updated successfully.',
            'data' => new DealResource($updated->load(['customer:id,name', 'company:id,name', 'owner:id,name'])),
        ]);
    }

    public function destroy(Deal $deal): JsonResponse
    {
        $this->authorize('delete', $deal);

        $this->dealService->delete($deal);

        return response()->json(['message' => 'Deal deleted successfully.']);
    }
}
