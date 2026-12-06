<?php

use App\Models\Slider;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage sliders', function () {
    auth()->logout();

    $this->get(route('sliders.index'))->assertRedirect(route('login'));
});

it('displays the slider listing and show page', function () {
    $slider = Slider::create([
        'heading' => 'Winter Sale',
        'description' => 'Up to 50% off',
        'link' => 'https://example.com',
        'status' => 0,
    ]);

    $this->get(route('sliders.index'))
        ->assertOk()
        ->assertSee('All Slider')
        ->assertSee('Admin - Slider List')
        ->assertSee('id="slider-table"', false)
        ->assertSee('id="select-all"', false)
        ->assertSee('LaravelDataTables["slider-table"]', false)
        ->assertSee('dataTables.bootstrap5.min.css', false);

    $this->get(route('sliders.show', $slider))->assertOk()->assertSee('Winter Sale');
});

it('renders the create and edit forms', function () {
    $this->get(route('sliders.create'))
        ->assertOk()
        ->assertSee('Add Slider')
        ->assertSee('Create Slider');

    $slider = Slider::create([
        'heading' => 'Editable Slider',
        'status' => 0,
    ]);

    $this->get(route('sliders.edit', $slider))
        ->assertOk()
        ->assertSee('Edit Slider')
        ->assertSee('Update Slider')
        ->assertSee('Editable Slider');
});

it('stores a slider and optimizes the uploaded image to webp', function () {
    $this->post(route('sliders.store'), [
        'heading' => 'New Arrivals',
        'description' => 'Check out our latest collection',
        'link' => 'https://example.com/new',
        'status' => 0,
        'image' => UploadedFile::fake()->image('slider.jpg', 2400, 1200),
    ])->assertRedirect(route('sliders.index'));

    $slider = Slider::firstOrFail();

    expect($slider->heading)->toBe('New Arrivals')
        ->and($slider->status)->toBeFalse()
        ->and($slider->image)->toEndWith('.webp');

    Storage::disk('public')->assertExists($slider->image);

    $image = (new ImageManager(Driver::class))->decodePath(Storage::disk('public')->path($slider->image));

    expect($image->width())->toBe(1920)
        ->and($image->height())->toBeLessThanOrEqual(1200);
});

it('serves slider data for the datatable ajax request', function () {
    Slider::create([
        'heading' => 'Datatable Row',
        'description' => 'Loaded via ajax',
        'status' => 0,
    ]);

    $columns = collect(['checkbox', 'id', 'image', 'heading', 'description', 'link', 'status', 'action'])
        ->map(fn (string $column) => [
            'data' => $column,
            'name' => $column,
            'searchable' => 'true',
            'orderable' => 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ])
        ->all();

    $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->getJson(route('sliders.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $columns,
            'search' => ['value' => ''],
            'order' => [['column' => 1, 'dir' => 'desc']],
        ]))->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('data.0.heading', 'Datatable Row');
});

it('validates the slider payload', function () {
    $this->post(route('sliders.store'), [
        'heading' => '',
        'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
    ])->assertSessionHasErrors(['heading', 'image']);

    expect(Slider::count())->toBe(0);
});

it('updates a slider and replaces the old image', function () {
    Storage::disk('public')->put('sliders/old.webp', 'old-image');

    $slider = Slider::create([
        'heading' => 'Old Heading',
        'image' => 'sliders/old.webp',
        'status' => 0,
    ]);

    $this->put(route('sliders.update', $slider), [
        'heading' => 'Updated Heading',
        'description' => 'Updated description',
        'link' => 'https://example.com/updated',
        'status' => 1,
        'image' => UploadedFile::fake()->image('new.png', 800, 400),
    ])->assertRedirect(route('sliders.index'));

    $slider->refresh();

    expect($slider->heading)->toBe('Updated Heading')
        ->and($slider->status)->toBeTrue()
        ->and($slider->image)->not->toBe('sliders/old.webp')
        ->and($slider->image)->toEndWith('.webp');

    Storage::disk('public')->assertMissing('sliders/old.webp');
    Storage::disk('public')->assertExists($slider->image);
});

it('keeps the existing image when updating without a new one', function () {
    Storage::disk('public')->put('sliders/keep.webp', 'keep-image');

    $slider = Slider::create([
        'heading' => 'Keep Image',
        'image' => 'sliders/keep.webp',
        'status' => 0,
    ]);

    $this->put(route('sliders.update', $slider), [
        'heading' => 'Keep Image Updated',
        'status' => 0,
    ])->assertRedirect(route('sliders.index'));

    expect($slider->refresh()->image)->toBe('sliders/keep.webp');
    Storage::disk('public')->assertExists('sliders/keep.webp');
});

it('toggles the slider status', function () {
    $slider = Slider::create([
        'heading' => 'Toggle Me',
        'status' => 0,
    ]);

    $this->post(route('slider.status'), [
        'id' => $slider->id,
        'table' => 'slider',
    ])->assertOk()->assertSee('deactive');

    expect($slider->refresh()->status)->toBeTrue();

    $this->post(route('slider.status'), [
        'id' => $slider->id,
        'table' => 'slider',
    ])->assertOk()->assertSee('active');

    expect($slider->refresh()->status)->toBeFalse();
});

it('deletes a slider together with its image', function () {
    Storage::disk('public')->put('sliders/delete-me.webp', 'delete-me');

    $slider = Slider::create([
        'heading' => 'Delete Me',
        'image' => 'sliders/delete-me.webp',
        'status' => 0,
    ]);

    $this->delete(route('sliders.destroy', $slider))->assertRedirect(route('sliders.index'));

    expect(Slider::find($slider->id))->toBeNull();
    Storage::disk('public')->assertMissing('sliders/delete-me.webp');
});

it('bulk deletes selected sliders and their images', function () {
    Storage::disk('public')->put('sliders/bulk-one.webp', 'one');
    Storage::disk('public')->put('sliders/bulk-two.webp', 'two');

    $first = Slider::create(['heading' => 'First', 'image' => 'sliders/bulk-one.webp', 'status' => 0]);
    $second = Slider::create(['heading' => 'Second', 'image' => 'sliders/bulk-two.webp', 'status' => 0]);

    $this->post(route('slider.delete'), [
        'id' => [$first->id, $second->id],
        'table' => 'sliders',
    ])->assertRedirect();

    expect(Slider::count())->toBe(0);
    Storage::disk('public')->assertMissing('sliders/bulk-one.webp');
    Storage::disk('public')->assertMissing('sliders/bulk-two.webp');
});
