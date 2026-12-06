<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\BlogPostDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreBlogPostRequest;
use App\Http\Requests\Backend\UpdateBlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Traits\GeneratesUniqueSlug;
use App\Traits\OptimizedImageTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    use GeneratesUniqueSlug;
    use OptimizedImageTrait;

    /**
     * The disk where post images are stored.
     */
    private const IMAGE_DISK = 'public';

    /**
     * The directory (on the disk) where post images are stored.
     */
    private const IMAGE_DIRECTORY = 'blog_posts';

    /**
     * Display a listing of the resource.
     */
    public function index(BlogPostDataTable $dataTable)
    {
        return $dataTable->render('backend.blog_post.all_blog_post');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.blog_post.add_blog_post', [
            'categories' => $this->categoryOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogPostRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['post_slug'] = ($validated['post_slug'] ?? null)
            ?: $this->generateUniqueSlug(
                BlogPost::class,
                'post_slug',
                $validated['post_title'] ?? Str::random(10),
            );

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        BlogPost::create($validated);

        return redirect()
            ->route('blog-posts.index')
            ->with([
                'message' => 'Blog post created successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogPost $blogPost): View
    {
        return view('backend.blog_post.show_blog_post', compact('blogPost'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogPost $blogPost): View
    {
        return view('backend.blog_post.edit_blog_post', [
            'blogPost' => $blogPost,
            'categories' => $this->categoryOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlogPostRequest $request, BlogPost $blogPost): RedirectResponse
    {
        $validated = $request->validated();
        $validated['post_slug'] = ($validated['post_slug'] ?? null)
            ?: ($blogPost->post_slug ?: $this->generateUniqueSlug(
                BlogPost::class,
                'post_slug',
                $validated['post_title'] ?? Str::random(10),
                $blogPost->id,
            ));

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($blogPost->image, self::IMAGE_DISK);

            $validated['image'] = $this->storeOptimizedImage(
                $request->file('image'),
                self::IMAGE_DIRECTORY,
                disk: self::IMAGE_DISK,
            );
        }

        $blogPost->update($validated);

        return redirect()
            ->route('blog-posts.index')
            ->with([
                'message' => 'Blog post updated successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        $this->deleteStoredImage($blogPost->image, self::IMAGE_DISK);
        $blogPost->delete();

        return redirect()
            ->route('blog-posts.index')
            ->with([
                'message' => 'Blog post deleted successfully',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Delete one or multiple posts from the datatable.
     */
    public function delete(Request $request): RedirectResponse
    {
        $posts = BlogPost::whereIn('id', (array) $request->input('id'))->get();

        foreach ($posts as $post) {
            $this->deleteStoredImage($post->image, self::IMAGE_DISK);
            $post->delete();
        }

        return redirect()->back()->with([
            'message' => 'Blog post(s) deleted successfully',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Get the category options for the form.
     *
     * @return array<int, string>
     */
    private function categoryOptions(): array
    {
        return BlogCategory::orderBy('blog_category')->pluck('blog_category', 'id')->all();
    }
}
