<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Requests\Deal\StoreDealRequest;
use App\Http\Requests\Deal\UpdateDealRequest;
use App\Http\Requests\Deal\UpdateDealStageRequest;
use App\Models\Deal;
use App\Services\DealService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected DealService $dealService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Deal::class);

        $filters = $this->filters($request, ['search', 'stage', 'owner_id', 'customer_id', 'company_id', 'closing_from', 'closing_to', 'sort', 'direction']);

        if ($request->input('view', 'kanban') === 'kanban') {
            $stages = ['new', 'qualified', 'proposal', 'negotiation', 'won', 'lost'];
            $dealsByStage = [];

            foreach ($stages as $stage) {
                $stageFilters = array_merge($filters, ['stage' => $stage]);
                $dealsByStage[$stage] = $this->dealService
                    ->list($stageFilters, 100)
                    ->items();
            }

            return view('deals.index', [
                'dealsByStage' => $dealsByStage,
                'stages' => $stages,
                'view' => 'kanban',
            ]);
        }

        $deals = $this->dealService->list($filters, $this->perPage($request));

        return view('deals.index', compact('deals'));
    }

    public function create(): View
    {
        $this->authorize('create', Deal::class);

        return view('deals.create');
    }

    public function store(StoreDealRequest $request): RedirectResponse
    {
        $this->authorize('create', Deal::class);

        $this->dealService->create($request->validated());

        return redirect()
            ->route('deals.index')
            ->with('success', 'Deal created successfully.');
    }

    public function show(Deal $deal): View
    {
        $this->authorize('view', $deal);

        $deal->load(['customer:id,name', 'company:id,name', 'owner:id,name', 'lead:id,title', 'creator:id,name']);

        return view('deals.show', compact('deal'));
    }

    public function edit(Deal $deal): View
    {
        $this->authorize('update', $deal);

        return view('deals.edit', compact('deal'));
    }

    public function update(UpdateDealRequest $request, Deal $deal): RedirectResponse
    {
        $this->authorize('update', $deal);

        $this->dealService->update($deal, $request->validated());

        return redirect()
            ->route('deals.index')
            ->with('success', 'Deal updated successfully.');
    }

    public function destroy(Deal $deal): RedirectResponse
    {
        $this->authorize('delete', $deal);

        $this->dealService->delete($deal);

        return redirect()
            ->route('deals.index')
            ->with('success', 'Deal deleted successfully.');
    }

    public function updateStage(UpdateDealStageRequest $request, Deal $deal): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $this->authorize('update', $deal);

        $validated = $request->validated();

        if (! empty($validated['lost_reason'])) {
            $this->dealService->update($deal, ['lost_reason' => $validated['lost_reason']]);
            $deal->refresh();
        }

        $deal = $this->dealService->updateStage(
            $deal,
            $validated['stage'],
            $validated['order'] ?? null
        );

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Deal stage updated successfully.',
                'deal' => $deal,
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Deal stage updated successfully.');
    }
}
