<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesListing;
use App\Http\Requests\Email\BulkEmailRequest;
use App\Http\Requests\Email\SendEmailRequest;
use App\Http\Requests\Email\StoreEmailTemplateRequest;
use App\Http\Requests\Email\UpdateEmailTemplateRequest;
use App\Models\EmailHistory;
use App\Models\EmailTemplate;
use App\Services\EmailService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailController extends Controller
{
    use HandlesListing;

    public function __construct(
        protected EmailService $emailService,
    ) {
    }

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('emails.view'), 403);

        $histories = EmailHistory::query()
            ->with(['user:id,name', 'template:id,name'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->input('search');
                $query->where(function ($builder) use ($search): void {
                    $builder->where('to_email', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->latest()
            ->paginate($this->perPage($request));

        return view('emails.index', compact('histories'));
    }

    public function compose(): View
    {
        abort_unless(auth()->user()->can('emails.create'), 403);

        $templates = EmailTemplate::query()->where('is_active', true)->orderBy('name')->get();

        return view('emails.compose', compact('templates'));
    }

    public function send(SendEmailRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('emails.create'), 403);

        $validated = $request->validated();
        $template = isset($validated['email_template_id'])
            ? EmailTemplate::query()->find($validated['email_template_id'])
            : null;

        $emailable = $this->resolveEmailable(
            $validated['emailable_type'] ?? null,
            $validated['emailable_id'] ?? null
        );

        $this->emailService->send(
            to: $validated['to'],
            subject: $validated['subject'],
            body: $validated['body'],
            cc: $validated['cc'] ?? [],
            bcc: $validated['bcc'] ?? [],
            template: $template,
            emailable: $emailable
        );

        return redirect()
            ->route('emails.index')
            ->with('success', 'Email sent successfully.');
    }

    public function bulk(BulkEmailRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('emails.create'), 403);

        $validated = $request->validated();
        $template = isset($validated['email_template_id'])
            ? EmailTemplate::query()->find($validated['email_template_id'])
            : null;

        $emailable = $this->resolveEmailable(
            $validated['emailable_type'] ?? null,
            $validated['emailable_id'] ?? null
        );

        $results = $this->emailService->sendBulk(
            recipients: $validated['recipients'],
            subject: $validated['subject'],
            body: $validated['body'],
            template: $template,
            emailable: $emailable
        );

        $sent = $results->where('status', 'sent')->count();

        return redirect()
            ->route('emails.index')
            ->with('success', "{$sent} of {$results->count()} emails sent successfully.");
    }

    public function templates(): View
    {
        abort_unless(auth()->user()->can('emails.view'), 403);

        $templates = EmailTemplate::query()
            ->with('creator:id,name')
            ->latest()
            ->paginate($this->perPage(request()));

        return view('emails.templates.index', compact('templates'));
    }

    public function createTemplate(): View
    {
        abort_unless(auth()->user()->can('emails.create'), 403);

        return view('emails.templates.create');
    }

    public function storeTemplate(StoreEmailTemplateRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('emails.create'), 403);

        EmailTemplate::query()->create([
            ...$request->validated(),
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('emails.templates.index')
            ->with('success', 'Email template created successfully.');
    }

    public function editTemplate(EmailTemplate $template): View
    {
        abort_unless(auth()->user()->can('emails.edit'), 403);

        return view('emails.templates.edit', compact('template'));
    }

    public function updateTemplate(UpdateEmailTemplateRequest $request, EmailTemplate $template): RedirectResponse
    {
        abort_unless(auth()->user()->can('emails.edit'), 403);

        $template->update($request->validated());

        return redirect()
            ->route('emails.templates.index')
            ->with('success', 'Email template updated successfully.');
    }

    public function destroyTemplate(EmailTemplate $template): RedirectResponse
    {
        abort_unless(auth()->user()->can('emails.delete'), 403);

        $template->delete();

        return redirect()
            ->route('emails.templates.index')
            ->with('success', 'Email template deleted successfully.');
    }

    protected function resolveEmailable(?string $type, ?int $id): ?Model
    {
        if (! $type || ! $id || ! class_exists($type)) {
            return null;
        }

        return $type::query()->find($id);
    }
}
