<?php

namespace App\Http\Controllers;

use App\Http\Requests\FileManager\StoreFileRequest;
use App\Models\Attachment;
use App\Services\FileManagerService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileManagerController extends Controller
{
    public function __construct(
        protected FileManagerService $fileManagerService,
    ) {
    }

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('files.view'), 403);

        $attachable = $this->resolveAttachable(
            $request->input('attachable_type'),
            (int) $request->input('attachable_id')
        );

        $files = $attachable
            ? $this->fileManagerService->list($attachable)
            : Attachment::query()->with('uploader:id,name')->latest()->paginate(20);

        return view('files.index', compact('files', 'attachable'));
    }

    public function store(StoreFileRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('files.create'), 403);

        $attachable = $this->resolveAttachable(
            $request->validated('attachable_type'),
            $request->validated('attachable_id')
        );

        abort_unless($attachable, 404, 'Attachable record not found.');

        $this->fileManagerService->upload($request->file('file'), $attachable);

        return redirect()
            ->back()
            ->with('success', 'File uploaded successfully.');
    }

    public function download(Attachment $file): StreamedResponse
    {
        abort_unless(auth()->user()->can('files.view'), 403);

        return Storage::disk($file->disk)->download($file->file_path, $file->file_name);
    }

    public function preview(Attachment $file): StreamedResponse
    {
        abort_unless(auth()->user()->can('files.view'), 403);

        return Storage::disk($file->disk)->response($file->file_path, $file->file_name, [
            'Content-Type' => $file->mime_type,
        ]);
    }

    public function destroy(Attachment $file): RedirectResponse
    {
        abort_unless(auth()->user()->can('files.delete'), 403);

        $this->fileManagerService->delete($file);

        return redirect()
            ->back()
            ->with('success', 'File deleted successfully.');
    }

    protected function resolveAttachable(?string $type, ?int $id): ?Model
    {
        if (! $type || ! $id || ! class_exists($type)) {
            return null;
        }

        return $type::query()->find($id);
    }
}
