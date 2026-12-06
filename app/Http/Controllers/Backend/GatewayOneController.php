<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\GatewayOneDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreGatewayOneRequest;
use App\Http\Requests\Backend\UpdateGatewayOneRequest;
use App\Models\GatewayOne;
use App\Traits\OptimizedImageTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GatewayOneController extends Controller
{
    use OptimizedImageTrait;

    /**
     * The disk where images are stored.
     */
    private const IMAGE_DISK = 'public';

    /**
     * The directory (on the disk) where images are stored.
     */
    private const IMAGE_DIRECTORY = 'gateway-ones';

    /**
     * Display a listing of the resource.
     */
    public function index(GatewayOneDataTable $dataTable)
    {
        return $dataTable->render('backend.gateway_one.all_gateway_one');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.gateway_one.add_gateway_one');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGatewayOneRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['image'] = $this->storeOptimizedImage(
            $request->file('image'),
            self::IMAGE_DIRECTORY,
            disk: self::IMAGE_DISK,
        );

        GatewayOne::create($validated);

        return redirect()
            ->route('gateway-ones.index')
            ->with([
                'message' => 'Gateway one created successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(GatewayOne $gatewayOne): View
    {
        return view('backend.gateway_one.show_gateway_one', compact('gatewayOne'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GatewayOne $gatewayOne): View
    {
        return view('backend.gateway_one.edit_gateway_one', compact('gatewayOne'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGatewayOneRequest $request, GatewayOne $gatewayOne): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($gatewayOne->image, self::IMAGE_DISK);

            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        $gatewayOne->update($validated);

        return redirect()
            ->route('gateway-ones.index')
            ->with([
                'message' => 'Gateway one updated successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GatewayOne $gatewayOne): RedirectResponse
    {
        $this->deleteStoredImage($gatewayOne->image, self::IMAGE_DISK);
        $gatewayOne->delete();

        return redirect()
            ->route('gateway-ones.index')
            ->with([
                'message' => 'Gateway one deleted successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Delete one or multiple records from the datatable.
     */
    public function delete(Request $request): RedirectResponse
    {
        $records = GatewayOne::whereIn('id', (array) $request->input('id'))->get();

        foreach ($records as $record) {
            $this->deleteStoredImage($record->image, self::IMAGE_DISK);
            $record->delete();
        }

        return redirect()->back()->with([
            'message' => 'Gateway one(s) deleted successfully',
            'alert-type' => 'success',
        ]);
    }
}
