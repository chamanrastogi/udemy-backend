<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ServiceDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreServiceRequest;
use App\Http\Requests\Backend\UpdateServiceRequest;
use App\Models\Service;
use App\Traits\CommonTrait;
use App\Traits\OptimizedImageTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use CommonTrait {
        StatusUpdate as updateStatus;
    }
    use OptimizedImageTrait;

    /**
     * The disk where service images are stored.
     */
    private const IMAGE_DISK = 'public';

    /**
     * The directory (on the disk) where service images are stored.
     */
    private const IMAGE_DIRECTORY = 'services';

    /**
     * Display a listing of the resource.
     */
    public function index(ServiceDataTable $dataTable)
    {
        return $dataTable->render('backend.service.all_service');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.service.add_service');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->integer('status');
        $validated['slug'] = ($validated['slug'] ?? null) ?: $this->generateUniqueSlug($validated['service_name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with([
                'message' => 'Service created successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service): View
    {
        return view('backend.service.show_service', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service): View
    {
        return view('backend.service.edit_service', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->integer('status');
        $validated['slug'] = ($validated['slug'] ?? null) ?: $service->slug;

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($service->image, self::IMAGE_DISK);

            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with([
                'message' => 'Service updated successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $this->deleteStoredImage($service->image, self::IMAGE_DISK);
        $service->delete();

        return redirect()
            ->route('services.index')
            ->with([
                'message' => 'Service deleted successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Toggle the status of the given service.
     */
    public function status(Request $request)
    {
        return $this->updateStatus($request);
    }

    /**
     * Delete one or multiple services from the datatable.
     */
    public function delete(Request $request)
    {
        $services = Service::whereIn('id', (array) $request->input('id'))->get();

        foreach ($services as $service) {
            $this->deleteStoredImage($service->image, self::IMAGE_DISK);
            $service->delete();
        }

        return redirect()->back()->with([
            'message' => 'Service(s) deleted successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Build a unique slug for the given service name.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: Str::random(10);
        $slug = $base;
        $suffix = 2;

        while (Service::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
