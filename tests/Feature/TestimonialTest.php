<?php

use App\Models\Testimonial;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage testimonials', function () {
    auth()->logout();

    $this->get(route('testimonials.index'))->assertRedirect(route('login'));
});

it('displays the testimonial listing and show page', function () {
    $testimonial = Testimonial::create([
        'name' => 'Jane Doe',
        'position' => 'CEO, Acme',
        'message' => 'Great service!',
    ]);

    $this->get(route('testimonials.index'))
        ->assertOk()
        ->assertSee('All Testimonial')
        ->assertSee('id="testimonial-table"', false)
        ->assertSee('LaravelDataTables["testimonial-table"]', false);

    $this->get(route('testimonials.show', $testimonial))->assertOk()->assertSee('Jane Doe');
});

it('renders the create and edit forms', function () {
    $this->get(route('testimonials.create'))
        ->assertOk()
        ->assertSee('Add Testimonial')
        ->assertSee('Create Testimonial');

    $testimonial = Testimonial::create([
        'name' => 'Editable',
        'position' => 'Manager',
    ]);

    $this->get(route('testimonials.edit', $testimonial))
        ->assertOk()
        ->assertSee('Edit Testimonial')
        ->assertSee('Editable');
});

it('stores a testimonial', function () {
    $this->post(route('testimonials.store'), [
        'name' => 'John Smith',
        'position' => 'Founder',
        'message' => 'Highly recommended.',
    ])->assertRedirect(route('testimonials.index'));

    expect(Testimonial::firstOrFail())
        ->name->toBe('John Smith')
        ->position->toBe('Founder')
        ->message->toBe('Highly recommended.');
});

it('validates the testimonial payload', function () {
    $this->post(route('testimonials.store'), [
        'name' => '',
        'position' => '',
    ])->assertSessionHasErrors(['name', 'position']);

    expect(Testimonial::count())->toBe(0);
});

it('updates a testimonial', function () {
    $testimonial = Testimonial::create([
        'name' => 'Old Name',
        'position' => 'Old Position',
    ]);

    $this->put(route('testimonials.update', $testimonial), [
        'name' => 'New Name',
        'position' => 'New Position',
        'message' => 'Updated message',
    ])->assertRedirect(route('testimonials.index'));

    expect($testimonial->refresh())
        ->name->toBe('New Name')
        ->position->toBe('New Position')
        ->message->toBe('Updated message');
});

it('deletes a testimonial', function () {
    $testimonial = Testimonial::create([
        'name' => 'Delete Me',
        'position' => 'Position',
    ]);

    $this->delete(route('testimonials.destroy', $testimonial))
        ->assertRedirect(route('testimonials.index'));

    expect(Testimonial::find($testimonial->id))->toBeNull();
});

it('bulk deletes selected testimonials', function () {
    $first = Testimonial::create(['name' => 'First', 'position' => 'A']);
    $second = Testimonial::create(['name' => 'Second', 'position' => 'B']);

    $this->post(route('testimonials.delete'), [
        'id' => [$first->id, $second->id],
    ])->assertRedirect();

    expect(Testimonial::count())->toBe(0);
});

it('serves testimonial data for the datatable ajax request', function () {
    Testimonial::create([
        'name' => 'Datatable Person',
        'position' => 'Tester',
        'message' => 'Loaded via ajax',
    ]);

    $columns = collect(['checkbox', 'id', 'name', 'position', 'message', 'action'])
        ->map(fn (string $column) => [
            'data' => $column,
            'name' => $column,
            'searchable' => 'true',
            'orderable' => 'true',
            'search' => ['value' => '', 'regex' => 'false'],
        ])
        ->all();

    $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
        ->getJson(route('testimonials.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => $columns,
            'search' => ['value' => ''],
            'order' => [['column' => 1, 'dir' => 'desc']],
        ]))->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('data.0.name', 'Datatable Person');
});
