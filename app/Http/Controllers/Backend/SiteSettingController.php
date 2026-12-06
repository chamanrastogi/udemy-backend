<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /**
     * Show the form for editing the site settings.
     */
    public function edit(): View
    {
        $siteSetting = SiteSetting::firstOrCreate([]);

        return view('backend.site_setting.edit_site_setting', compact('siteSetting'));
    }

    /**
     * Update the site settings in storage.
     */
    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $siteSetting = SiteSetting::firstOrCreate([]);
        $siteSetting->update($request->validated());

        return redirect()
            ->route('settings.edit')
            ->with([
                'message' => 'Site settings updated successfully',
                'alert-type' => 'success',
            ]);
    }
}
