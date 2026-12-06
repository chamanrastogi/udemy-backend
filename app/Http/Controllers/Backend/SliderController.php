<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SliderDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreSliderRequest;
use App\Http\Requests\Backend\UpdateSliderRequest;
use App\Models\Slider;
use App\Traits\CommonTrait;
use App\Traits\OptimizedImageTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SliderController extends Controller
{
    use CommonTrait {
        StatusUpdate as updateStatus;
    }
    use OptimizedImageTrait;

    /**
     * The disk where slider images are stored.
     */
    private const IMAGE_DISK = 'public';

    /**
     * The directory (on the disk) where slider images are stored.
     */
    private const IMAGE_DIRECTORY = 'sliders';

    /**
     * Display a listing of the resource.
     */
    public function index(SliderDataTable $dataTable)
    {
        return $dataTable->render('backend.slider.all_slider');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.slider.add_slider');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSliderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->integer('status');

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        Slider::create($validated);

        return redirect()
            ->route('sliders.index')
            ->with([
                'message' => 'Slider created successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Slider $slider): View
    {
        return view('backend.slider.show_slider', compact('slider'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider): View
    {
        return view('backend.slider.edit_slider', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSliderRequest $request, Slider $slider): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->integer('status');

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($slider->image, self::IMAGE_DISK);

            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        $slider->update($validated);

        return redirect()
            ->route('sliders.index')
            ->with([
                'message' => 'Slider updated successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider): RedirectResponse
    {
        $this->deleteStoredImage($slider->image, self::IMAGE_DISK);
        $slider->delete();

        return redirect()
            ->route('sliders.index')
            ->with([
                'message' => 'Slider deleted successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Toggle the status of the given slider.
     */
    public function status(Request $request)
    {
        return $this->updateStatus($request);
    }

    /**
     * Delete one or multiple sliders from the datatable.
     */
    public function delete(Request $request)
    {
        $sliders = Slider::whereIn('id', (array) $request->input('id'))->get();

        foreach ($sliders as $slider) {
            $this->deleteStoredImage($slider->image, self::IMAGE_DISK);
            $slider->delete();
        }

        return redirect()->back()->with([
            'message' => 'Slider(s) deleted successfully',
            'alert-type' => 'success',
        ]);
    }
}
