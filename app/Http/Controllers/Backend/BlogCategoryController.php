<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\BlogCategoryDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreBlogCategoryRequest;
use App\Http\Requests\Backend\UpdateBlogCategoryRequest;
use App\Models\BlogCategory;
use App\Traits\GeneratesUniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    use GeneratesUniqueSlug;

    /**
     * Display a listing of the resource.
     */
    public function index(BlogCategoryDataTable $dataTable)
    {
        return $dataTable->render('backend.blog_category.all_blog_category');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.blog_category.add_blog_category');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = ($validated['slug'] ?? null)
            ?: $this->generateUniqueSlug(BlogCategory::class, 'slug', $validated['blog_category']);

        BlogCategory::create($validated);

        return redirect()
            ->route('blog-categories.index')
            ->with([
                'message' => 'Blog category created successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogCategory $blogCategory): View
    {
        return view('backend.blog_category.show_blog_category', compact('blogCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogCategory $blogCategory): View
    {
        return view('backend.blog_category.edit_blog_category', compact('blogCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlogCategoryRequest $request, BlogCategory $blogCategory): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = ($validated['slug'] ?? null)
            ?: ($blogCategory->slug ?: $this->generateUniqueSlug(
                BlogCategory::class,
                'slug',
                $validated['blog_category'],
                $blogCategory->id,
            ));

        $blogCategory->update($validated);

        return redirect()
            ->route('blog-categories.index')
            ->with([
                'message' => 'Blog category updated successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        $blogCategory->delete();

        return redirect()
            ->route('blog-categories.index')
            ->with([
                'message' => 'Blog category deleted successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Delete one or multiple categories from the datatable.
     */
    public function delete(Request $request): RedirectResponse
    {
        BlogCategory::whereIn('id', (array) $request->input('id'))->delete();

        return redirect()->back()->with([
            'message' => 'Blog category(s) deleted successfully',
            'alert-type' => 'success',
        ]);
    }
}
