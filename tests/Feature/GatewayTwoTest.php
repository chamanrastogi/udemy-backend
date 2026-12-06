<?php

use App\Models\GatewayTwo;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage gateway twos', function () {
    auth()->logout();

    $this->get(route('gateway-twos.index'))->assertRedirect(route('login'));
});

it('displays the gateway two listing and show page', function () {
    Storage::disk('public')->put('gateway-twos/one.webp', 'image');

    $gateway = GatewayTwo::create([
        'title' => 'Gateway Two',
        'description' => 'Description',
        'project' => '120',
        'review' => '80',
        'exerience' => '10',
        'image' => 'gateway-twos/one.webp',
    ]);

    $this->get(route('gateway-twos.index'))
        ->assertOk()
        ->assertSee('All Gateway Two')
        ->assertSee('id="gateway_two-table"', false)
        ->assertSee('LaravelDataTables["gateway_two-table"]', false);

    $this->get(route('gateway-twos.show', $gateway))->assertOk()->assertSee('Gateway Two');
});

it('renders the create and edit forms', function () {
    $this->get(route('gateway-twos.create'))
        ->assertOk()
        ->assertSee('Add Gateway Two')
        ->assertSee('Create Gateway Two');

    Storage::disk('public')->put('gateway-twos/edit.webp', 'image');

    $gateway = GatewayTwo::create([
        'title' => 'Editable',
        'project' => '1',
        'review' => '2',
        'exerience' => '3',
        'image' => 'gateway-twos/edit.webp',
    ]);

    $this->get(route('gateway-twos.edit', $gateway))
        ->assertOk()
        ->assertSee('Edit Gateway Two')
        ->assertSee('Editable');
});

it('stores a gateway two with an optimized image', function () {
    $this->post(route('gateway-twos.store'), [
        'title' => 'New Gateway Two',
        'description' => 'Description',
        'project' => '150',
        'review' => '90',
        'exerience' => '12',
        'image' => UploadedFile::fake()->image('gateway.jpg', 2400, 1200),
    ])->assertRedirect(route('gateway-twos.index'));

    $gateway = GatewayTwo::firstOrFail();

    expect($gateway->title)->toBe('New Gateway Two')
        ->and($gateway->project)->toBe('150')
        ->and($gateway->image)->toEndWith('.webp');

    Storage::disk('public')->assertExists($gateway->image);

    $image = (new ImageManager(Driver::class))->decodePath(Storage::disk('public')->path($gateway->image));

    expect($image->width())->toBe(1920);
});

it('validates the gateway two payload', function () {
    $this->post(route('gateway-twos.store'), [
        'title' => '',
        'project' => '',
        'review' => '',
        'exerience' => '',
    ])->assertSessionHasErrors(['title', 'project', 'review', 'exerience', 'image']);

    expect(GatewayTwo::count())->toBe(0);
});

it('updates a gateway two and replaces the old image', function () {
    Storage::disk('public')->put('gateway-twos/old.webp', 'old-image');

    $gateway = GatewayTwo::create([
        'title' => 'Old',
        'project' => '1',
        'review' => '2',
        'exerience' => '3',
        'image' => 'gateway-twos/old.webp',
    ]);

    $this->put(route('gateway-twos.update', $gateway), [
        'title' => 'Updated',
        'project' => '10',
        'review' => '20',
        'exerience' => '30',
        'image' => UploadedFile::fake()->image('new.png', 800, 400),
    ])->assertRedirect(route('gateway-twos.index'));

    $gateway->refresh();

    expect($gateway->title)->toBe('Updated')
        ->and($gateway->image)->not->toBe('gateway-twos/old.webp')
        ->and($gateway->image)->toEndWith('.webp');

    Storage::disk('public')->assertMissing('gateway-twos/old.webp');
    Storage::disk('public')->assertExists($gateway->image);
});

it('keeps the existing image when updating without a new one', function () {
    Storage::disk('public')->put('gateway-twos/keep.webp', 'keep-image');

    $gateway = GatewayTwo::create([
        'title' => 'Keep',
        'project' => '1',
        'review' => '2',
        'exerience' => '3',
        'image' => 'gateway-twos/keep.webp',
    ]);

    $this->put(route('gateway-twos.update', $gateway), [
        'title' => 'Keep Updated',
        'project' => '4',
        'review' => '5',
        'exerience' => '6',
    ])->assertRedirect(route('gateway-twos.index'));

    expect($gateway->refresh()->image)->toBe('gateway-twos/keep.webp');
    Storage::disk('public')->assertExists('gateway-twos/keep.webp');
});

it('deletes a gateway two together with its image', function () {
    Storage::disk('public')->put('gateway-twos/delete.webp', 'delete-me');

    $gateway = GatewayTwo::create([
        'title' => 'Delete',
        'project' => '1',
        'review' => '2',
        'exerience' => '3',
        'image' => 'gateway-twos/delete.webp',
    ]);

    $this->delete(route('gateway-twos.destroy', $gateway))
        ->assertRedirect(route('gateway-twos.index'));

    expect(GatewayTwo::find($gateway->id))->toBeNull();
    Storage::disk('public')->assertMissing('gateway-twos/delete.webp');
});

it('bulk deletes selected gateway twos and their images', function () {
    Storage::disk('public')->put('gateway-twos/a.webp', 'a');
    Storage::disk('public')->put('gateway-twos/b.webp', 'b');

    $first = GatewayTwo::create([
        'title' => 'A',
        'project' => '1',
        'review' => '2',
        'exerience' => '3',
        'image' => 'gateway-twos/a.webp',
    ]);

    $second = GatewayTwo::create([
        'title' => 'B',
        'project' => '1',
        'review' => '2',
        'exerience' => '3',
        'image' => 'gateway-twos/b.webp',
    ]);

    $this->post(route('gateway-twos.delete'), [
        'id' => [$first->id, $second->id],
    ])->assertRedirect();

    expect(GatewayTwo::count())->toBe(0);
    Storage::disk('public')->assertMissing('gateway-twos/a.webp');
    Storage::disk('public')->assertMissing('gateway-twos/b.webp');
});

it('serves gateway two data for the datatable ajax request', function () {
    Storage::disk('public')->put('gateway-twos/ajax.webp', 'image');

    GatewayTwo::create([
        'title' => 'Datatable Gateway Two',
        'project' => '1',
        'review' => '2',
        'exerience' => '3',
        'image' => 'gateway-twos/ajax.webp',
    ]);

    $columns = collect(['checkbox', 'id', 'image', 'title', 'project', 'review', 'exerience', 'action'])
        ->map(fn (string $column) => [
            'data' => $column,
            'name' => $column,
            'searchable' => 'true',
            'orderable' => 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ])
        ->all();

    $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->getJson(route('gateway-twos.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $columns,
            'search' => ['value' => ''],
            'order' => [['column' => 1, 'dir' => 'desc']],
        ]))->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('data.0.title', 'Datatable Gateway Two');
});
