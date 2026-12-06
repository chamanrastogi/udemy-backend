<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateAboutPageRequest;
use App\Models\AboutPage;
use App\Traits\OptimizedImageTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    use OptimizedImageTrait;

    /**
     * The disk where the image is stored.
     */
    private const IMAGE_DISK = 'public';

    /**
     * The directory (on the disk) where the image is stored.
     */
    private const IMAGE_DIRECTORY = 'about';

    /**
     * Show the form for editing the about page.
     */
    public function edit(): View
    {
        $aboutPage = AboutPage::firstOrCreate([]);

        return view('backend.about_page.edit_about_page', compact('aboutPage'));
    }

    /**
     * Update the about page in storage.
     */
    public function update(UpdateAboutPageRequest $request): RedirectResponse
    {
        $aboutPage = AboutPage::firstOrCreate([]);
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($aboutPage->image, self::IMAGE_DISK);

            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        $aboutPage->update($validated);

        return redirect()
            ->route('about.edit')
            ->with([
                'message' => 'About page updated successfully',
                'alert-type' => 'success',
            ]);
    }
}
