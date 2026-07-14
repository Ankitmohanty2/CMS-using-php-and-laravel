<?php

namespace App\Traits;

use App\Models\Activity;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model): void {
            $model->logModelActivity('created');
        });

        static::updated(function (Model $model): void {
            $model->logModelActivity('updated', ['changes' => $model->getChanges()]);
        });

        static::deleted(function (Model $model): void {
            $model->logModelActivity('deleted');
        });
    }

    /**
     * @return MorphMany<Activity, $this>
     */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    protected function logModelActivity(string $action, array $properties = []): void
    {
        app(ActivityLogger::class)->log(
            $action,
            $this->getActivityModule(),
            $this->getActivityDescription($action),
            $this,
            $properties
        );
    }

    protected function getActivityModule(): string
    {
        return property_exists($this, 'activityModule')
            ? (string) $this->activityModule
            : strtolower(class_basename($this)).'s';
    }

    protected function getActivityDescription(string $action): string
    {
        $label = $this->getActivityLabel();

        return match ($action) {
            'created' => "{$label} was created",
            'updated' => "{$label} was updated",
            'deleted' => "{$label} was deleted",
            default => "{$label} activity: {$action}",
        };
    }

    protected function getActivityLabel(): string
    {
        foreach (['title', 'name', 'email'] as $attribute) {
            if (! empty($this->{$attribute})) {
                return (string) $this->{$attribute};
            }
        }

        return class_basename($this)." #{$this->getKey()}";
    }
}
