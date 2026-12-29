<?php

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\EditCv;
use App\Filament\Resources\Notes\NoteResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Widgets\SiteOverview;
use App\Models\Cv;
use App\Models\Note;
use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

test('signed-out visitors are sent to the sign-in page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

test('the sign-in form has no remember me option', function () {
    Livewire::test(Login::class)
        ->assertFormFieldExists('email')
        ->assertFormFieldExists('password')
        ->assertFormFieldDoesNotExist('remember');
});

test('the owner can sign in with the right details', function () {
    $user = User::factory()->create(['password' => 'correct-password']);

    Livewire::test(Login::class)
        ->fillForm(['email' => $user->email, 'password' => 'correct-password'])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);
});

test('wrong details do not sign in', function () {
    $user = User::factory()->create(['password' => 'correct-password']);

    Livewire::test(Login::class)
        ->fillForm(['email' => $user->email, 'password' => 'wrong-password'])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

test('sign-in stops after five attempts a minute, even with the right password', function () {
    $user = User::factory()->create(['password' => 'correct-password']);

    foreach (range(1, 5) as $attempt) {
        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'wrong-password'])
            ->call('authenticate');
    }

    Livewire::test(Login::class)
        ->fillForm(['email' => $user->email, 'password' => 'correct-password'])
        ->call('authenticate');

    $this->assertGuest();
});

test('a signed-in owner can open the dashboard on the live environment', function () {
    app()['env'] = 'production';

    $this->actingAs(User::factory()->create())
        ->get('/admin')
        ->assertOk();
});

test('the profile page opens inside the admin layout, with the menu', function () {
    $this->actingAs(User::factory()->create());

    $this->get(filament()->getProfileUrl())
        ->assertOk()
        ->assertSee('fi-sidebar', false)
        ->assertSee('Profile');
});

test('signing out ends the session', function () {
    $this->actingAs(User::factory()->create())
        ->post('/admin/logout')
        ->assertRedirect();

    $this->assertGuest();
});

test('the dashboard shows the site\'s state and links to where it changes', function () {
    Cv::current()->update([
        'is_published' => false,
        'name' => 'Sam Rivera',
        'title' => 'Developer',
        'location' => null,
        'summary' => 'TODO: write a summary',
        'links' => [],
        'experience' => [],
        'skills' => [],
        'education' => [],
        'footer_credit' => null,
        'footer_disclaimer' => null,
    ]);
    Project::factory()->published()->count(2)->create();
    Project::factory()->create();
    Note::factory()->create();
    $this->actingAs(User::factory()->create());

    Livewire::test(SiteOverview::class)
        ->assertSeeInOrder(['Site', 'Draft', 'Visitors see Coming soon'])
        ->assertSeeInOrder(['Projects', '2 published', '1 draft'])
        ->assertSeeInOrder(['Notes', '0 published', '1 draft'])
        ->assertSeeInOrder(['CV gaps', '1', 'TODO marker left to fill in'])
        ->assertSee(EditCv::getUrl())
        ->assertSee(ProjectResource::getUrl());

    Cv::current()->update(['is_published' => true, 'summary' => 'I build Laravel apps.']);

    Livewire::test(SiteOverview::class)
        ->assertSeeInOrder(['Site', 'Published', 'Visitors see the site'])
        ->assertSeeInOrder(['CV gaps', 'None', 'Nothing left to fill in']);

    config(['app.url' => 'https://samr.dev']);

    Livewire::test(Dashboard::class)
        ->assertActionHasUrl('viewSite', 'https://samr.dev')
        ->assertActionShouldOpenUrlInNewTab('viewSite')
        ->assertActionHasUrl('newProject', ProjectResource::getUrl('create'))
        ->assertActionHasUrl('newNote', NoteResource::getUrl('create'));
});

test('the menu counts drafts, and shows nothing without them', function () {
    expect(ProjectResource::getNavigationBadge())->toBeNull();

    Project::factory()->count(2)->create();
    Project::factory()->published()->create();
    Note::factory()->create();

    expect(ProjectResource::getNavigationBadge())->toBe('2')
        ->and(NoteResource::getNavigationBadge())->toBe('1');
});
