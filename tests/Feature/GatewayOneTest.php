<?php

use App\Models\GatewayOne;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage gateway ones', function () {
    auth()->logout();

    $this->get(route('gateway-ones.index'))->assertRedirect(route('login'));
});

it('displays the gateway one listing and show page', function () {
    Storage::disk('public')->put('gateway-ones/one.webp', 'image');

    $gateway = GatewayOne::create([
        'title' => 'Gateway Title',
        'phone' => '+123456789',
        'description' => 'Some description',
        'image' => 'gateway-ones/one.webp',
    ]);

    $this->get(route('gateway-ones.index'))
        ->assertOk()
        ->assertSee('All Gateway One')
        ->assertSee('id="gateway_one-table"', false)
        ->assertSee('LaravelDataTables["gateway_one-table"]', false);

    $this->get(route('gateway-ones.show', $gateway))->assertOk()->assertSee('Gateway Title');
});

it('renders the create and edit forms', function () {
    $this->get(route('gateway-ones.create'))
        ->assertOk()
        ->assertSee('Add Gateway One')
        ->assertSee('Create Gateway One');

    Storage::disk('public')->put('gateway-ones/edit.webp', 'image');

    $gateway = GatewayOne::create([
        'title' => 'Editable',
        'phone' => '123',
        'image' => 'gateway-ones/edit.webp',
    ]);

    $this->get(route('gateway-ones.edit', $gateway))
        ->assertOk()
        ->assertSee('Edit Gateway One')
        ->assertSee('Editable');
});

it('stores a gateway one with an optimized image', function () {
    $this->post(route('gateway-ones.store'), [
        'title' => 'New Gateway',
        'phone' => '+987654321',
        'description' => 'Gateway description',
        'image' => UploadedFile::fake()->image('gateway.jpg', 2400, 1200),
    ])->assertRedirect(route('gateway-ones.index'));

    $gateway = GatewayOne::firstOrFail();

    expect($gateway->title)->toBe('New Gateway')
        ->and($gateway->image)->toEndWith('.webp');

    Storage::disk('public')->assertExists($gateway->image);

    $image = (new ImageManager(Driver::class))->decodePath(Storage::disk('public')->path($gateway->image));

    expect($image->width())->toBe(1920);
});

it('validates the gateway one payload', function () {
    $this->post(route('gateway-ones.store'), [
        'title' => '',
        'phone' => '',
    ])->assertSessionHasErrors(['title', 'phone', 'image']);

    expect(GatewayOne::count())->toBe(0);
});

it('updates a gateway one and replaces the old image', function () {
    Storage::disk('public')->put('gateway-ones/old.webp', 'old-image');

    $gateway = GatewayOne::create([
        'title' => 'Old Gateway',
        'phone' => '111',
        'image' => 'gateway-ones/old.webp',
    ]);

    $this->put(route('gateway-ones.update', $gateway), [
        'title' => 'Updated Gateway',
        'phone' => '222',
        'description' => 'Updated',
        'image' => UploadedFile::fake()->image('new.png', 800, 400),
    ])->assertRedirect(route('gateway-ones.index'));

    $gateway->refresh();

    expect($gateway->title)->toBe('Updated Gateway')
        ->and($gateway->image)->not->toBe('gateway-ones/old.webp')
        ->and($gateway->image)->toEndWith('.webp');

    Storage::disk('public')->assertMissing('gateway-ones/old.webp');
    Storage::disk('public')->assertExists($gateway->image);
});

it('keeps the existing image when updating without a new one', function () {
    Storage::disk('public')->put('gateway-ones/keep.webp', 'keep-image');

    $gateway = GatewayOne::create([
        'title' => 'Keep Gateway',
        'phone' => '333',
        'image' => 'gateway-ones/keep.webp',
    ]);

    $this->put(route('gateway-ones.update', $gateway), [
        'title' => 'Keep Gateway Updated',
        'phone' => '444',
    ])->assertRedirect(route('gateway-ones.index'));

    expect($gateway->refresh()->image)->toBe('gateway-ones/keep.webp');
    Storage::disk('public')->assertExists('gateway-ones/keep.webp');
});

it('deletes a gateway one together with its image', function () {
    Storage::disk('public')->put('gateway-ones/delete.webp', 'delete-me');

    $gateway = GatewayOne::create([
        'title' => 'Delete Gateway',
        'phone' => '555',
        'image' => 'gateway-ones/delete.webp',
    ]);

    $this->delete(route('gateway-ones.destroy', $gateway))
        ->assertRedirect(route('gateway-ones.index'));

    expect(GatewayOne::find($gateway->id))->toBeNull();
    Storage::disk('public')->assertMissing('gateway-ones/delete.webp');
});

it('bulk deletes selected gateway ones and their images', function () {
    Storage::disk('public')->put('gateway-ones/a.webp', 'a');
    Storage::disk('public')->put('gateway-ones/b.webp', 'b');

    $first = GatewayOne::create([
        'title' => 'A',
        'phone' => '1',
        'image' => 'gateway-ones/a.webp',
    ]);

    $second = GatewayOne::create([
        'title' => 'B',
        'phone' => '2',
        'image' => 'gateway-ones/b.webp',
    ]);

    $this->post(route('gateway-ones.delete'), [
        'id' => [$first->id, $second->id],
    ])->assertRedirect();

    expect(GatewayOne::count())->toBe(0);
    Storage::disk('public')->assertMissing('gateway-ones/a.webp');
    Storage::disk('public')->assertMissing('gateway-ones/b.webp');
});

it('serves gateway one data for the datatable ajax request', function () {
    Storage::disk('public')->put('gateway-ones/ajax.webp', 'image');

    GatewayOne::create([
        'title' => 'Datatable Gateway',
        'phone' => '999',
        'image' => 'gateway-ones/ajax.webp',
    ]);

    $columns = collect(['checkbox', 'id', 'image', 'title', 'phone', 'description', 'action'])
        ->map(fn (string $column) => [
            'data' => $column,
            'name' => $column,
            'searchable' => 'true',
            'orderable' => 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ])
        ->all();

    $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->getJson(route('gateway-ones.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $columns,
            'search' => ['value' => ''],
            'order' => [['column' => 1, 'dir' => 'desc']],
        ]))->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('data.0.title', 'Datatable Gateway');
});
