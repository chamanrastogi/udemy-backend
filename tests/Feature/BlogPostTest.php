<?php

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage blog posts', function () {
    auth()->logout();

    $this->get(route('blog-posts.index'))->assertRedirect(route('login'));
});

it('displays the blog post listing and show page', function () {
    $category = BlogCategory::create([
        'blog_category' => 'News',
        'slug' => 'news',
    ]);

    $post = BlogPost::create([
        'blogcat_id' => $category->id,
        'post_title' => 'First Post',
        'post_slug' => 'first-post',
    ]);

    $this->get(route('blog-posts.index'))
        ->assertOk()
        ->assertSee('All Blog Post')
        ->assertSee('id="blog_post-table"', false)
        ->assertSee('LaravelDataTables["blog_post-table"]', false);

    $this->get(route('blog-posts.show', $post))->assertOk()->assertSee('First Post');
});

it('renders the create and edit forms with category options', function () {
    BlogCategory::create(['blog_category' => 'Guides', 'slug' => 'guides']);

    $this->get(route('blog-posts.create'))
        ->assertOk()
        ->assertSee('Add Blog Post')
        ->assertSee('Create Blog Post')
        ->assertSee('Guides');
});

it('stores a blog post with an optimized image and generated slug', function () {
    $category = BlogCategory::create([
        'blog_category' => 'News',
        'slug' => 'news',
    ]);

    $this->post(route('blog-posts.store'), [
        'blogcat_id' => $category->id,
        'post_title' => 'Hello World',
        'long_descp' => 'A long description.',
        'image' => UploadedFile::fake()->image('post.jpg', 2400, 1200),
    ])->assertRedirect(route('blog-posts.index'));

    $post = BlogPost::firstOrFail();

    expect($post->post_title)->toBe('Hello World')
        ->and($post->post_slug)->toBe('hello-world')
        ->and($post->image)->toEndWith('.webp');

    Storage::disk('public')->assertExists($post->image);

    $image = (new ImageManager(Driver::class))->decodePath(Storage::disk('public')->path($post->image));

    expect($image->width())->toBe(1920)
        ->and($image->height())->toBeLessThanOrEqual(1200);
});

it('validates the blog post payload', function () {
    $this->post(route('blog-posts.store'), [
        'blogcat_id' => 999,
        'post_title' => 'Missing category',
        'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
    ])->assertSessionHasErrors(['blogcat_id', 'image']);

    expect(BlogPost::count())->toBe(0);
});

it('updates a blog post and replaces the old image', function () {
    Storage::disk('public')->put('blog_posts/old.webp', 'old-image');

    $category = BlogCategory::create([
        'blog_category' => 'News',
        'slug' => 'news',
    ]);

    $post = BlogPost::create([
        'blogcat_id' => $category->id,
        'post_title' => 'Old Title',
        'post_slug' => 'old-title',
        'image' => 'blog_posts/old.webp',
    ]);

    $this->put(route('blog-posts.update', $post), [
        'blogcat_id' => $category->id,
        'post_title' => 'Updated Title',
        'post_slug' => 'updated-title',
        'long_descp' => 'Updated body',
        'image' => UploadedFile::fake()->image('new.png', 800, 400),
    ])->assertRedirect(route('blog-posts.index'));

    $post->refresh();

    expect($post->post_title)->toBe('Updated Title')
        ->and($post->post_slug)->toBe('updated-title')
        ->and($post->image)->not->toBe('blog_posts/old.webp')
        ->and($post->image)->toEndWith('.webp');

    Storage::disk('public')->assertMissing('blog_posts/old.webp');
    Storage::disk('public')->assertExists($post->image);
});

it('deletes a blog post together with its image', function () {
    Storage::disk('public')->put('blog_posts/delete-me.webp', 'delete-me');

    $category = BlogCategory::create(['blog_category' => 'News', 'slug' => 'news']);

    $post = BlogPost::create([
        'blogcat_id' => $category->id,
        'post_title' => 'Delete Me',
        'post_slug' => 'delete-me',
        'image' => 'blog_posts/delete-me.webp',
    ]);

    $this->delete(route('blog-posts.destroy', $post))
        ->assertRedirect(route('blog-posts.index'));

    expect(BlogPost::find($post->id))->toBeNull();
    Storage::disk('public')->assertMissing('blog_posts/delete-me.webp');
});

it('bulk deletes selected blog posts and their images', function () {
    Storage::disk('public')->put('blog_posts/one.webp', 'one');
    Storage::disk('public')->put('blog_posts/two.webp', 'two');

    $category = BlogCategory::create(['blog_category' => 'News', 'slug' => 'news']);

    $first = BlogPost::create([
        'blogcat_id' => $category->id,
        'post_title' => 'One',
        'post_slug' => 'one',
        'image' => 'blog_posts/one.webp',
    ]);

    $second = BlogPost::create([
        'blogcat_id' => $category->id,
        'post_title' => 'Two',
        'post_slug' => 'two',
        'image' => 'blog_posts/two.webp',
    ]);

    $this->post(route('blog-posts.delete'), [
        'id' => [$first->id, $second->id],
    ])->assertRedirect();

    expect(BlogPost::count())->toBe(0);
    Storage::disk('public')->assertMissing('blog_posts/one.webp');
    Storage::disk('public')->assertMissing('blog_posts/two.webp');
});

it('serves blog post data for the datatable ajax request', function () {
    $category = BlogCategory::create(['blog_category' => 'News', 'slug' => 'news']);

    BlogPost::create([
        'blogcat_id' => $category->id,
        'post_title' => 'Datatable Post',
        'post_slug' => 'datatable-post',
    ]);

    $columns = collect(['checkbox', 'id', 'image', 'post_title', 'blog_category', 'post_slug', 'action'])
        ->map(fn (string $column) => [
            'data' => $column,
            'name' => $column,
            'searchable' => 'true',
            'orderable' => 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ])
        ->all();

    $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->getJson(route('blog-posts.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $columns,
            'search' => ['value' => ''],
            'order' => [['column' => 1, 'dir' => 'desc']],
        ]))->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('data.0.post_title', 'Datatable Post');
});
