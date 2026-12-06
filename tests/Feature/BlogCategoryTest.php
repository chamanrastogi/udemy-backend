<?php

use App\Models\BlogCategory;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage blog categories', function () {
    auth()->logout();

    $this->get(route('blog-categories.index'))->assertRedirect(route('login'));
});

it('displays the blog category listing and show page', function () {
    $category = BlogCategory::create([
        'blog_category' => 'News',
        'slug' => 'news',
    ]);

    $this->get(route('blog-categories.index'))
        ->assertOk()
        ->assertSee('All Blog Category')
        ->assertSee('id="blog_category-table"', false)
        ->assertSee('LaravelDataTables["blog_category-table"]', false);

    $this->get(route('blog-categories.show', $category))->assertOk()->assertSee('News');
});

it('renders the create and edit forms', function () {
    $this->get(route('blog-categories.create'))
        ->assertOk()
        ->assertSee('Add Blog Category')
        ->assertSee('Create Blog Category');

    $category = BlogCategory::create([
        'blog_category' => 'Editable',
        'slug' => 'editable',
    ]);

    $this->get(route('blog-categories.edit', $category))
        ->assertOk()
        ->assertSee('Edit Blog Category')
        ->assertSee('Editable');
});

it('stores a blog category with a generated slug', function () {
    $this->post(route('blog-categories.store'), [
        'blog_category' => 'Company Updates',
    ])->assertRedirect(route('blog-categories.index'));

    expect(BlogCategory::firstOrFail()->slug)->toBe('company-updates');
});

it('generates a unique slug for duplicate category names', function () {
    $this->post(route('blog-categories.store'), ['blog_category' => 'Guides']);
    $this->post(route('blog-categories.store'), ['blog_category' => 'Guides']);

    expect(BlogCategory::orderBy('id')->pluck('slug')->all())
        ->toBe(['guides', 'guides-2']);
});

it('validates the blog category payload', function () {
    BlogCategory::create([
        'blog_category' => 'Existing',
        'slug' => 'existing',
    ]);

    $this->post(route('blog-categories.store'), [
        'blog_category' => '',
        'slug' => 'existing',
    ])->assertSessionHasErrors(['blog_category', 'slug']);

    expect(BlogCategory::count())->toBe(1);
});

it('updates a blog category', function () {
    $category = BlogCategory::create([
        'blog_category' => 'Old Name',
        'slug' => 'old-name',
    ]);

    $this->put(route('blog-categories.update', $category), [
        'blog_category' => 'New Name',
        'slug' => 'new-name',
    ])->assertRedirect(route('blog-categories.index'));

    expect($category->refresh()->blog_category)->toBe('New Name')
        ->and($category->slug)->toBe('new-name');
});

it('deletes a blog category', function () {
    $category = BlogCategory::create([
        'blog_category' => 'Delete Me',
        'slug' => 'delete-me',
    ]);

    $this->delete(route('blog-categories.destroy', $category))
        ->assertRedirect(route('blog-categories.index'));

    expect(BlogCategory::find($category->id))->toBeNull();
});

it('bulk deletes selected blog categories', function () {
    $first = BlogCategory::create(['blog_category' => 'First', 'slug' => 'first']);
    $second = BlogCategory::create(['blog_category' => 'Second', 'slug' => 'second']);

    $this->post(route('blog-categories.delete'), [
        'id' => [$first->id, $second->id],
    ])->assertRedirect();

    expect(BlogCategory::count())->toBe(0);
});

it('serves blog category data for the datatable ajax request', function () {
    BlogCategory::create([
        'blog_category' => 'Datatable Row',
        'slug' => 'datatable-row',
    ]);

    $columns = collect(['checkbox', 'id', 'blog_category', 'slug', 'action'])
        ->map(fn (string $column) => [
            'data' => $column,
            'name' => $column,
            'searchable' => 'true',
            'orderable' => 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ])
        ->all();

    $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->getJson(route('blog-categories.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $columns,
            'search' => ['value' => ''],
            'order' => [['column' => 1, 'dir' => 'desc']],
        ]))->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('data.0.blog_category', 'Datatable Row');
});
