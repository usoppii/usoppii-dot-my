<?php

use App\Filament\Pages\EditCv;
use App\Models\Cv;
use App\Models\Note;
use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
    Cv::current()->update(['is_published' => false, 'site_name' => 'samr.dev']);
});

test('visitors see only the Coming soon page while the site is a draft', function (string $address) {
    Project::factory()->published()->create(['slug' => 'shop-rebuild'])->update(['slug' => 'shop-rebuild-2']);
    Note::factory()->published()->create(['slug' => 'why-filament', 'category' => 'Laravel']);

    $this->get($address)
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex')
        ->assertSee('<title>samr.dev</title>', false)
        ->assertSeeInOrder(['$ php artisan launch', '&gt; Building the CV... done', '&gt; Adding projects... done', '&gt; This site is coming soon.'], false)
        ->assertDontSee('shop-rebuild')
        ->assertDontSee('why-filament');
})->with([
    'the CV' => '/',
    'projects' => '/projects',
    'a project' => '/projects/shop-rebuild-2',
    'an old project address' => '/projects/shop-rebuild',
    'notes' => '/notes',
    'a category' => '/notes?category=laravel',
    'a note' => '/notes/why-filament',
    'the sitemap' => '/sitemap.xml',
    'an unknown address' => '/no-such-page',
]);

test('the signed-in owner sees the whole site with a Draft bar', function () {
    $project = Project::factory()->published()->create(['title' => 'Shop Rebuild']);
    $this->actingAs(User::factory()->create());

    $this->get(route('projects.show', $project))
        ->assertOk()
        ->assertSee('Shop Rebuild')
        ->assertSee('Draft: only you can see this site.')
        ->assertSee('href="'.EditCv::getUrl().'"', false);
});

test('a published site shows visitors the real pages and no Draft bar', function () {
    Cv::current()->update(['is_published' => true]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('This site is coming soon.')
        ->assertDontSee('Draft: only you can see this site.')
        ->assertHeaderMissing('X-Robots-Tag');
});

test('the admin sign-in page still works while the site is a draft', function () {
    $this->get(route('filament.admin.auth.login'))->assertOk()->assertDontSee('This site is coming soon.');
});

test('the owner publishes the site from the CV page', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(EditCv::class)
        ->assertSchemaStateSet(['is_published' => false])
        ->fillForm(['is_published' => true])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Cv::current()->fresh()->is_published)->toBeTrue();
});
