<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SettingService
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @return Collection<int, Setting>
     */
    public function getAll(): Collection
    {
        return Setting::query()->orderBy('group')->orderBy('key')->get();
    }

    /**
     * @param  array<string, array{value: mixed, group?: string, type?: string}|mixed>  $settings
     * @return Collection<int, Setting>
     */
    public function updateMany(array $settings): Collection
    {
        return DB::transaction(function () use ($settings): Collection {
            $updated = collect();

            foreach ($settings as $key => $payload) {
                if (is_array($payload)) {
                    $value = $payload['value'] ?? null;
                    $group = $payload['group'] ?? 'general';
                    $type = $payload['type'] ?? 'text';
                } else {
                    $value = $payload;
                    $group = 'general';
                    $type = 'text';
                }

                $setting = Setting::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => $value, 'group' => $group, 'type' => $type]
                );

                Cache::forget("setting.{$key}");
                $updated->push($setting);
            }

            $this->activityLogger->log(
                'updated',
                'settings',
                'Application settings updated',
                properties: ['keys' => array_keys($settings)]
            );

            return $updated;
        });
    }
}
