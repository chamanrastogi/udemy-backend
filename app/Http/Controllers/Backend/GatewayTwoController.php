<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\GatewayTwoDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreGatewayTwoRequest;
use App\Http\Requests\Backend\UpdateGatewayTwoRequest;
use App\Models\GatewayTwo;
use App\Traits\OptimizedImageTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GatewayTwoController extends Controller
{
    use OptimizedImageTrait;

    /**
     * The disk where images are stored.
     */
    private const IMAGE_DISK = 'public';

    /**
     * The directory (on the disk) where images are stored.
     */
    private const IMAGE_DIRECTORY = 'gateway-twos';

    /**
     * Display a listing of the resource.
     */
    public function index(GatewayTwoDataTable $dataTable)
    {
        return $dataTable->render('backend.gateway_two.all_gateway_two');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.gateway_two.add_gateway_two');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGatewayTwoRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['image'] = $this->storeOptimizedImage(
            $request->file('image'),
            self::IMAGE_DIRECTORY,
            disk: self::IMAGE_DISK,
        );

        GatewayTwo::create($validated);

        return redirect()
            ->route('gateway-twos.index')
            ->with([
                'message' => 'Gateway two created successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(GatewayTwo $gatewayTwo): View
    {
        return view('backend.gateway_two.show_gateway_two', compact('gatewayTwo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GatewayTwo $gatewayTwo): View
    {
        return view('backend.gateway_two.edit_gateway_two', compact('gatewayTwo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGatewayTwoRequest $request, GatewayTwo $gatewayTwo): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($gatewayTwo->image, self::IMAGE_DISK);

            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        $gatewayTwo->update($validated);

        return redirect()
            ->route('gateway-twos.index')
            ->with([
                'message' => 'Gateway two updated successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GatewayTwo $gatewayTwo): RedirectResponse
    {
        $this->deleteStoredImage($gatewayTwo->image, self::IMAGE_DISK);
        $gatewayTwo->delete();

        return redirect()
            ->route('gateway-twos.index')
            ->with([
                'message' => 'Gateway two deleted successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Delete one or multiple records from the datatable.
     */
    public function delete(Request $request): RedirectResponse
    {
        $records = GatewayTwo::whereIn('id', (array) $request->input('id'))->get();

        foreach ($records as $record) {
            $this->deleteStoredImage($record->image, self::IMAGE_DISK);
            $record->delete();
        }

        return redirect()->back()->with([
            'message' => 'Gateway two(s) deleted successfully',
            'alert-type' => 'success',
        ]);
    }
}
