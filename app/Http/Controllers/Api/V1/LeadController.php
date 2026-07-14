<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Controllers\Controller;
use App\Http\Requests\Lead\StoreLeadRequest;
use App\Http\Requests\Lead\UpdateLeadRequest;
use App\Http\Resources\LeadResource;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LeadController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected LeadService $leadService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Lead::class);

        $leads = $this->leadService->list(
            $this->filters($request, ['search', 'status', 'source', 'owner_id', 'company_id', 'converted', 'follow_up_date', 'sort', 'direction']),
            $this->perPage($request)
        );

        return LeadResource::collection($leads);
    }

    public function store(StoreLeadRequest $request): JsonResponse
    {
        $this->authorize('create', Lead::class);

        $lead = $this->leadService->create($request->validated());

        return response()->json([
            'message' => 'Lead created successfully.',
            'data' => new LeadResource($lead->load(['owner:id,name', 'company:id,name'])),
        ], 201);
    }

    public function show(Lead $lead): LeadResource
    {
        $this->authorize('view', $lead);

        $lead->load(['owner:id,name', 'company:id,name', 'customer:id,name']);

        return new LeadResource($lead);
    }

    public function update(UpdateLeadRequest $request, Lead $lead): JsonResponse
    {
        $this->authorize('update', $lead);

        $updated = $this->leadService->update($lead, $request->validated());

        return response()->json([
            'message' => 'Lead updated successfully.',
            'data' => new LeadResource($updated->load(['owner:id,name', 'company:id,name'])),
        ]);
    }

    public function destroy(Lead $lead): JsonResponse
    {
        $this->authorize('delete', $lead);

        $this->leadService->delete($lead);

        return response()->json(['message' => 'Lead deleted successfully.']);
    }
}
