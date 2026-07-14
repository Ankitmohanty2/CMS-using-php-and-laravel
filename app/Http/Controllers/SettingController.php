<?php

namespace App\Http\Controllers;

use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService,
    ) {
    }

    public function edit(): View
    {
        abort_unless(auth()->user()->can('settings.view'), 403);

        $settings = $this->settingService->getAll()->groupBy('group');

        return view('settings.edit', compact('settings'));
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('settings.edit'), 403);

        $this->settingService->updateMany($request->validated('settings'));

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Settings updated successfully.');
    }
}
