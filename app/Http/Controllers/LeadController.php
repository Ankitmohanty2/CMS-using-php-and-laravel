<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Requests\Lead\ConvertLeadRequest;
use App\Http\Requests\Lead\StoreLeadRequest;
use App\Http\Requests\Lead\UpdateLeadRequest;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected LeadService $leadService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Lead::class);

        $leads = $this->leadService->list(
            $this->filters($request, ['search', 'status', 'source', 'owner_id', 'company_id', 'converted', 'follow_up_date', 'sort', 'direction']),
            $this->perPage($request)
        );

        return view('leads.index', compact('leads'));
    }

    public function create(): View
    {
        $this->authorize('create', Lead::class);

        return view('leads.create');
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $this->authorize('create', Lead::class);

        $this->leadService->create($request->validated());

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead): View
    {
        $this->authorize('view', $lead);

        $lead->load(['owner:id,name', 'company:id,name', 'customer:id,name', 'creator:id,name']);

        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead): View
    {
        $this->authorize('update', $lead);

        return view('leads.edit', compact('lead'));
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        $this->leadService->update($lead, $request->validated());

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $this->authorize('delete', $lead);

        $this->leadService->delete($lead);

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead deleted successfully.');
    }

    public function convert(ConvertLeadRequest $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        $customer = $this->leadService->convertToCustomer($lead, $request->validated());

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Lead converted to customer successfully.');
    }
}
