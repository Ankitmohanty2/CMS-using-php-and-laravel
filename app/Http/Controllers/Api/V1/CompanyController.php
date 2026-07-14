<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Controllers\Controller;
use App\Http\Requests\Company\StoreCompanyRequest;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CompanyController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected CompanyService $companyService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Company::class);

        $companies = $this->companyService->list(
            $this->filters($request, ['search', 'status', 'industry', 'country', 'sort', 'direction']),
            $this->perPage($request)
        );

        return CompanyResource::collection($companies);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $this->authorize('create', Company::class);

        $company = $this->companyService->create($request->validated());

        return response()->json([
            'message' => 'Company created successfully.',
            'data' => new CompanyResource($company->load('creator:id,name')),
        ], 201);
    }

    public function show(Company $company): CompanyResource
    {
        $this->authorize('view', $company);

        $company->load(['creator:id,name'])->loadCount(['customers', 'leads', 'deals']);

        return new CompanyResource($company);
    }

    public function update(UpdateCompanyRequest $request, Company $company): JsonResponse
    {
        $this->authorize('update', $company);

        $updated = $this->companyService->update($company, $request->validated());

        return response()->json([
            'message' => 'Company updated successfully.',
            'data' => new CompanyResource($updated->load('creator:id,name')),
        ]);
    }

    public function destroy(Company $company): JsonResponse
    {
        $this->authorize('delete', $company);

        $this->companyService->delete($company);

        return response()->json(['message' => 'Company deleted successfully.']);
    }
}
