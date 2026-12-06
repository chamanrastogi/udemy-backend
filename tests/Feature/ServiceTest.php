<?php

use App\Models\Service;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage services', function () {
    auth()->logout();

    $this->get(route('services.index'))->assertRedirect(route('login'));
});

it('displays the service listing and show page', function () {
    $service = Service::create([
        'service_name' => 'Web Design',
        'slug' => 'web-design',
        'service_desc' => 'Beautiful websites',
        'status' => 0,
    ]);

    $this->get(route('services.index'))
        ->assertOk()
        ->assertSee('All Service')
        ->assertSee('Admin - Service List')
        ->assertSee('id="service-table"', false)
        ->assertSee('LaravelDataTables["service-table"]', false);

    $this->get(route('services.show', $service))->assertOk()->assertSee('Web Design');
});

it('renders the create and edit forms', function () {
    $this->get(route('services.create'))
        ->assertOk()
        ->assertSee('Add Service')
        ->assertSee('Create Service');

    $service = Service::create([
        'service_name' => 'Consulting',
        'slug' => 'consulting',
        'status' => 0,
    ]);

    $this->get(route('services.edit', $service))
        ->assertOk()
        ->assertSee('Edit Service')
        ->assertSee('Update Service')
        ->assertSee('Consulting');
});

it('stores a service with an optimized image and generated slug', function () {
    $this->post(route('services.store'), [
        'service_name' => 'Mobile App Development',
        'service_desc' => 'Native and cross-platform apps',
        'icon' => 'mdi mdi-cellphone',
        'status' => 0,
        'image' => UploadedFile::fake()->image('service.jpg', 2400, 1200),
    ])->assertRedirect(route('services.index'));

    $service = Service::firstOrFail();

    expect($service->service_name)->toBe('Mobile App Development')
        ->and($service->slug)->toBe('mobile-app-development')
        ->and($service->icon)->toBe('mdi mdi-cellphone')
        ->and($service->status)->toBeFalse()
        ->and($service->image)->toEndWith('.webp');

    Storage::disk('public')->assertExists($service->image);

    $image = (new ImageManager(Driver::class))->decodePath(Storage::disk('public')->path($service->image));

    expect($image->width())->toBe(1920)
        ->and($image->height())->toBeLessThanOrEqual(1200);
});

it('generates a unique slug when duplicate names are used', function () {
    $this->post(route('services.store'), [
        'service_name' => 'SEO Audit',
        'status' => 0,
    ])->assertRedirect(route('services.index'));

    $this->post(route('services.store'), [
        'service_name' => 'SEO Audit',
        'status' => 0,
    ])->assertRedirect(route('services.index'));

    expect(Service::orderBy('id')->pluck('slug')->all())
        ->toBe(['seo-audit', 'seo-audit-2']);
});

it('validates the service payload and slug uniqueness', function () {
    Service::create([
        'service_name' => 'Existing',
        'slug' => 'existing',
        'status' => 0,
    ]);

    $this->post(route('services.store'), [
        'service_name' => '',
        'slug' => 'existing',
        'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
    ])->assertSessionHasErrors(['service_name', 'slug', 'image']);

    expect(Service::count())->toBe(1);
});

it('updates a service and replaces the old image', function () {
    Storage::disk('public')->put('services/old.webp', 'old-image');

    $service = Service::create([
        'service_name' => 'Old Service',
        'slug' => 'old-service',
        'image' => 'services/old.webp',
        'status' => 0,
    ]);

    $this->put(route('services.update', $service), [
        'service_name' => 'Updated Service',
        'slug' => 'updated-service',
        'service_desc' => 'Updated description',
        'status' => 1,
        'image' => UploadedFile::fake()->image('new.png', 800, 400),
    ])->assertRedirect(route('services.index'));

    $service->refresh();

    expect($service->service_name)->toBe('Updated Service')
        ->and($service->slug)->toBe('updated-service')
        ->and($service->status)->toBeTrue()
        ->and($service->image)->not->toBe('services/old.webp')
        ->and($service->image)->toEndWith('.webp');

    Storage::disk('public')->assertMissing('services/old.webp');
    Storage::disk('public')->assertExists($service->image);
});

it('keeps the existing image and slug when updating without new values', function () {
    Storage::disk('public')->put('services/keep.webp', 'keep-image');

    $service = Service::create([
        'service_name' => 'Keep Service',
        'slug' => 'keep-service',
        'image' => 'services/keep.webp',
        'status' => 0,
    ]);

    $this->put(route('services.update', $service), [
        'service_name' => 'Keep Service Updated',
        'status' => 0,
    ])->assertRedirect(route('services.index'));

    $service->refresh();

    expect($service->slug)->toBe('keep-service')
        ->and($service->image)->toBe('services/keep.webp');

    Storage::disk('public')->assertExists('services/keep.webp');
});

it('toggles the service status', function () {
    $service = Service::create([
        'service_name' => 'Toggle Service',
        'slug' => 'toggle-service',
        'status' => 0,
    ]);

    $this->post(route('service.status'), [
        'id' => $service->id,
        'table' => 'service',
    ])->assertOk()->assertSee('deactive');

    expect($service->refresh()->status)->toBeTrue();

    $this->post(route('service.status'), [
        'id' => $service->id,
        'table' => 'service',
    ])->assertOk()->assertSee('active');

    expect($service->refresh()->status)->toBeFalse();
});

it('deletes a service together with its image', function () {
    Storage::disk('public')->put('services/delete-me.webp', 'delete-me');

    $service = Service::create([
        'service_name' => 'Delete Service',
        'slug' => 'delete-service',
        'image' => 'services/delete-me.webp',
        'status' => 0,
    ]);

    $this->delete(route('services.destroy', $service))->assertRedirect(route('services.index'));

    expect(Service::find($service->id))->toBeNull();
    Storage::disk('public')->assertMissing('services/delete-me.webp');
});

it('bulk deletes selected services and their images', function () {
    Storage::disk('public')->put('services/bulk-one.webp', 'one');
    Storage::disk('public')->put('services/bulk-two.webp', 'two');

    $first = Service::create([
        'service_name' => 'First',
        'slug' => 'first',
        'image' => 'services/bulk-one.webp',
        'status' => 0,
    ]);

    $second = Service::create([
        'service_name' => 'Second',
        'slug' => 'second',
        'image' => 'services/bulk-two.webp',
        'status' => 0,
    ]);

    $this->post(route('service.delete'), [
        'id' => [$first->id, $second->id],
        'table' => 'services',
    ])->assertRedirect();

    expect(Service::count())->toBe(0);
    Storage::disk('public')->assertMissing('services/bulk-one.webp');
    Storage::disk('public')->assertMissing('services/bulk-two.webp');
});

it('serves service data for the datatable ajax request', function () {
    Service::create([
        'service_name' => 'Datatable Service',
        'slug' => 'datatable-service',
        'status' => 0,
    ]);

    $columns = collect(['checkbox', 'id', 'image', 'service_name', 'slug', 'service_desc', 'icon', 'status', 'action'])
        ->map(fn (string $column) => [
            'data' => $column,
            'name' => $column,
            'searchable' => 'true',
            'orderable' => 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ])
        ->all();

    $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->getJson(route('services.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $columns,
            'search' => ['value' => ''],
            'order' => [['column' => 1, 'dir' => 'desc']],
        ]))->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('data.0.service_name', 'Datatable Service');
});
