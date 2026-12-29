<?php

use App\Filament\Pages\EditCv;
use App\Models\Cv;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('signed-out visitors are sent to sign in', function () {
    $this->get(EditCv::getUrl())->assertRedirect(route('filament.admin.auth.login'));
});

test('the owner sees the current CV and saved changes appear on the CV page', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(EditCv::class)
        ->assertSchemaStateSet(['name' => 'TODO: your name'])
        ->fillForm([
            'site_name' => 'samr.dev',
            'name' => 'Sam Rivera',
            'title' => 'Backend Developer',
            'location' => null,
            'summary' => 'I build Laravel apps.',
            'links' => [['label' => 'Email', 'text' => 'sam@example.com', 'url' => 'mailto:sam@example.com']],
            'experience' => [[
                'role' => 'Developer',
                'company' => 'Acme',
                'start' => 'Mar 2024',
                'end' => 'Present',
                'highlights' => [['text' => 'Cut page load time by half']],
            ]],
            'skills' => [['group' => 'Backend', 'items' => ['PHP', 'Laravel']]],
            'education' => [['qualification' => 'BSc Computing', 'school' => 'City University', 'start' => '2019', 'end' => '2022']],
            'footer_credit' => '<p>Made by <strong>Sam</strong>.</p>',
            'footer_disclaimer' => '<p>Views are my own.</p>',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $this->withoutVite()->get(route('home'))
        ->assertSee('<title>Backend Developer | samr.dev</title>', false)
        ->assertSee('&copy; '.date('Y').' samr.dev</p>', false)
        ->assertSee('<meta property="og:site_name" content="samr.dev">', false)
        ->assertSee('hover:text-accent">samr.dev</a>', false)
        ->assertSeeInOrder([
            'Sam Rivera',
            'Backend Developer</p>',
            'I build Laravel apps.',
            'href="mailto:sam@example.com"',
            'Developer, Acme',
            'Cut page load time by half',
            'PHP, Laravel',
            'BSc Computing, City University',
            'Made by <strong>Sam</strong>.',
            'Views are my own.',
        ], false)
        ->assertDontSee('TODO');
});

test('the admin panel is branded with the site name', function () {
    Cv::current()->update(['site_name' => 'samr.dev']);

    $this->get(route('filament.admin.auth.login'))->assertSee('samr.dev');
});

test('the form rejects missing details and unsafe link addresses', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(EditCv::class)
        ->fillForm([
            'site_name' => null,
            'name' => null,
            'summary' => str_repeat('a', 301),
            'links' => [['label' => 'Bad', 'text' => 'bad', 'url' => 'javascript:alert(1)']],
        ])
        ->call('save')
        ->assertHasFormErrors(['site_name' => 'required', 'name' => 'required', 'summary' => 'max', 'links.0.url'])
        ->assertNotNotified();

    expect(Cv::current()->fresh()->name)->toBe('TODO: your name');
});

test('an uploaded photo shows on the CV page, described by the owner\'s name', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());

    Livewire::test(EditCv::class)
        ->fillForm(['name' => 'Sam Rivera', 'photo' => [UploadedFile::fake()->image('me.jpg', 600, 600)]])
        ->call('save')
        ->assertHasNoFormErrors();

    $photo = Cv::current()->fresh()->photo;
    Storage::disk('public')->assertExists($photo);
    expect($photo)->toStartWith('cv/');

    $this->withoutVite()->get(route('home'))
        ->assertSee('src="'.Storage::disk('public')->url($photo).'" alt="Sam Rivera"', false)
        ->assertDontSee('data-photo-swap', false);
});

test('a casual photo turns the photo into a button with hover and tap hints', function () {
    Cv::current()->update(['photo' => 'cv/official.jpg', 'photo_casual' => 'cv/casual.jpg']);

    $this->withoutVite()->get(route('home'))
        ->assertSee('aria-label="Show casual photo"', false)
        ->assertSee('aria-pressed="false"', false)
        ->assertSee('cv/casual.jpg')
        ->assertSeeInOrder(['Hover me', 'Tap me']);
});

test('without the main photo, the CV page shows no photo at all', function () {
    Cv::current()->update(['photo' => null, 'photo_casual' => 'cv/casual.jpg']);

    $this->withoutVite()->get(route('home'))
        ->assertDontSee('cv/casual.jpg')
        ->assertDontSee('Hover me');
});

test('replacing or removing a photo deletes the old file', function () {
    Storage::fake('public');
    Storage::disk('public')->put('cv/old.jpg', 'old');
    Storage::disk('public')->put('cv/casual.jpg', 'casual');
    Cv::current()->update(['photo' => 'cv/old.jpg', 'photo_casual' => 'cv/casual.jpg']);
    $this->actingAs(User::factory()->create());

    Livewire::test(EditCv::class)
        ->fillForm(['photo' => [UploadedFile::fake()->image('new.jpg', 600, 600)], 'photo_casual' => null])
        ->call('save')
        ->assertHasNoFormErrors();

    Storage::disk('public')->assertMissing('cv/old.jpg');
    Storage::disk('public')->assertMissing('cv/casual.jpg');
    Storage::disk('public')->assertExists(Cv::current()->fresh()->photo);
});

test('the photo upload refuses files that are not images', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());

    Livewire::test(EditCv::class)
        ->fillForm(['photo' => [UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf')]])
        ->call('save')
        ->assertHasFormErrors(['photo']);
});
