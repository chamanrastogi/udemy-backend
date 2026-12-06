<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\TestimonialDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreTestimonialRequest;
use App\Http\Requests\Backend\UpdateTestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(TestimonialDataTable $dataTable)
    {
        return $dataTable->render('backend.testimonial.all_testimonial');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.testimonial.add_testimonial');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        Testimonial::create($request->validated());

        return redirect()
            ->route('testimonials.index')
            ->with([
                'message' => 'Testimonial created successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimonial $testimonial): View
    {
        return view('backend.testimonial.show_testimonial', compact('testimonial'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimonial $testimonial): View
    {
        return view('backend.testimonial.edit_testimonial', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($request->validated());

        return redirect()
            ->route('testimonials.index')
            ->with([
                'message' => 'Testimonial updated successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()
            ->route('testimonials.index')
            ->with([
                'message' => 'Testimonial deleted successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Delete one or multiple testimonials from the datatable.
     */
    public function delete(Request $request): RedirectResponse
    {
        Testimonial::whereIn('id', (array) $request->input('id'))->delete();

        return redirect()->back()->with([
            'message' => 'Testimonial(s) deleted successfully',
            'alert-type' => 'success',
        ]);
    }
}
