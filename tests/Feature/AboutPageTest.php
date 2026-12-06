<?php

use App\Models\AboutPage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
});

it('requires authentication to manage the about page', function () {
    auth()->logout();

    $this->get(route('about.edit'))->assertRedirect(route('login'));
});

it('shows the about page form using a single record', function () {
    $this->get(route('about.edit'))
        ->assertOk()
        ->assertSee('Update About Us Page')
        ->assertSee('Setup Growth')
        ->assertSee('Goal Achiever');

    $this->get(route('about.edit'))->assertOk();

    expect(AboutPage::count())->toBe(1);
});

it('updates the about page fields', function () {
    $this->put(route('about.update'), [
        'title' => 'About Acme',
        'description' => 'We help people grow.',
        'phone' => '+123456789',
        'setup_growth' => '120+',
        'problem_solving' => '300+',
        'passive_income' => '50+',
        'goal_achiever' => '1000+',
    ])->assertRedirect(route('about.edit'));

    $about = AboutPage::firstOrFail();

    expect($about->title)->toBe('About Acme')
        ->and($about->description)->toBe('We help people grow.')
        ->and($about->phone)->toBe('+123456789')
        ->and($about->setup_growth)->toBe('120+')
        ->and($about->problem_solving)->toBe('300+')
        ->and($about->passive_income)->toBe('50+')
        ->and($about->goal_achiever)->toBe('1000+');
});

it('updates the about page with an optimized image', function () {
    $this->put(route('about.update'), [
        'title' => 'About Acme',
        'image' => UploadedFile::fake()->image('about.jpg', 2400, 1200),
    ])->assertRedirect(route('about.edit'));

    $about = AboutPage::firstOrFail();

    expect($about->image)->toEndWith('.webp');

    Storage::disk('public')->assertExists($about->image);

    $image = (new ImageManager(Driver::class))->decodePath(Storage::disk('public')->path($about->image));

    expect($image->width())->toBe(1920)
        ->and($image->height())->toBeLessThanOrEqual(1200);
});

it('replaces the old about page image', function () {
    Storage::disk('public')->put('about/old.webp', 'old-image');

    AboutPage::create([
        'title' => 'Old About',
        'image' => 'about/old.webp',
    ]);

    $this->put(route('about.update'), [
        'title' => 'New About',
        'image' => UploadedFile::fake()->image('new.png', 800, 400),
    ])->assertRedirect(route('about.edit'));

    $about = AboutPage::firstOrFail();

    expect($about->image)->not->toBe('about/old.webp')
        ->and($about->image)->toEndWith('.webp');

    Storage::disk('public')->assertMissing('about/old.webp');
    Storage::disk('public')->assertExists($about->image);
});

it('validates the about page image', function () {
    $this->put(route('about.update'), [
        'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
    ])->assertSessionHasErrors('image');
});
