<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Controllers\Controller;
use App\Http\Requests\Contact\StoreContactRequest;
use App\Http\Requests\Contact\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContactController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected ContactService $contactService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Contact::class);

        $contacts = $this->contactService->list(
            $this->filters($request, ['search', 'contactable_type', 'contactable_id', 'is_primary', 'sort', 'direction']),
            $this->perPage($request)
        );

        return ContactResource::collection($contacts);
    }

    public function store(StoreContactRequest $request): JsonResponse
    {
        $this->authorize('create', Contact::class);

        $contact = $this->contactService->create($request->validated());

        return response()->json([
            'message' => 'Contact created successfully.',
            'data' => new ContactResource($contact->load(['contactable', 'creator:id,name'])),
        ], 201);
    }

    public function show(Contact $contact): ContactResource
    {
        $this->authorize('view', $contact);

        $contact->load(['contactable', 'creator:id,name']);

        return new ContactResource($contact);
    }

    public function update(UpdateContactRequest $request, Contact $contact): JsonResponse
    {
        $this->authorize('update', $contact);

        $updated = $this->contactService->update($contact, $request->validated());

        return response()->json([
            'message' => 'Contact updated successfully.',
            'data' => new ContactResource($updated),
        ]);
    }

    public function destroy(Contact $contact): JsonResponse
    {
        $this->authorize('delete', $contact);

        $this->contactService->delete($contact);

        return response()->json(['message' => 'Contact deleted successfully.']);
    }
}
