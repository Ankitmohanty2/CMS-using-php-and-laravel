<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileManagerService
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {
    }

    public function upload(UploadedFile $file, Model $attachable, ?string $disk = null): Attachment
    {
        $disk = $disk ?? config('filesystems.default', 'public');
        $directory = $this->resolveDirectory($attachable);
        $fileName = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        $filePath = $file->storeAs($directory, $fileName, $disk);

        $attachment = Attachment::query()->create([
            'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'disk' => $disk,
            'size' => $file->getSize(),
            'attachable_type' => $attachable->getMorphClass(),
            'attachable_id' => $attachable->getKey(),
            'uploaded_by' => auth()->id(),
        ]);

        $this->activityLogger->log(
            'uploaded',
            'files',
            "File \"{$attachment->file_name}\" uploaded",
            $attachable,
            ['attachment_id' => $attachment->id]
        );

        return $attachment->load('uploader:id,name');
    }

    public function delete(Attachment|int $attachment): bool
    {
        $record = $attachment instanceof Attachment
            ? $attachment
            : Attachment::query()->findOrFail($attachment);

        if (Storage::disk($record->disk)->exists($record->file_path)) {
            Storage::disk($record->disk)->delete($record->file_path);
        }

        $this->activityLogger->log(
            'deleted',
            'files',
            "File \"{$record->file_name}\" deleted",
            $record->attachable,
            ['attachment_id' => $record->id]
        );

        return (bool) $record->delete();
    }

    /**
     * @return Collection<int, Attachment>
     */
    public function list(Model $attachable): Collection
    {
        return Attachment::query()
            ->where('attachable_type', $attachable->getMorphClass())
            ->where('attachable_id', $attachable->getKey())
            ->with('uploader:id,name')
            ->latest()
            ->get();
    }

    protected function resolveDirectory(Model $attachable): string
    {
        $type = Str::snake(class_basename($attachable));

        return "attachments/{$type}/{$attachable->getKey()}";
    }
}
