<?php

use App\Models\Cv;

beforeEach(function () {
    $this->withoutVite();
});

test('each public page loads and marks itself as current in the navigation', function (string $route, string $heading) {
    Cv::current()->update(['name' => 'Test Person']);

    $response = $this->get(route($route));

    $response->assertOk()->assertSeeInOrder(['<h1', $heading, '</h1>'], false);

    preg_match_all('/<a\s+href="([^"]+)"\s+aria-current="page"/', $response->getContent(), $currentLinks);
    expect($currentLinks[1])->toBe([route($route)]);
})->with([
    'CV' => ['home', 'Test Person'],
    'projects' => ['projects', 'Projects'],
    'notes' => ['notes', 'Notes'],
]);

test('a CV link without a URL shows as plain text', function () {
    Cv::current()->update(['links' => [
        ['label' => 'GitHub', 'text' => 'linked-profile', 'url' => 'https://example.com/profile'],
        ['label' => 'LinkedIn', 'text' => 'unlinked-profile', 'url' => null],
    ]]);

    $response = $this->get(route('home'));

    $response->assertSee('href="https://example.com/profile"', false)->assertSee('unlinked-profile');
    expect($response->getContent())->not->toMatch('/<a[^>]*>\s*unlinked-profile/');
});

test('pages carry link preview tags, with the site card as the image', function () {
    Cv::current()->update(['title' => 'Web Developer', 'summary' => 'I build Laravel sites.']);

    $this->get(route('home'))->assertSeeInOrder([
        '<link rel="canonical" href="'.route('home').'">',
        '<meta property="og:type" content="website">',
        '<meta property="og:title" content="Web Developer">',
        '<meta property="og:description" content="I build Laravel sites.">',
        '<meta property="og:url" content="'.route('home').'">',
        '<meta property="og:image" content="'.asset('images/preview-card.png').'">',
    ], false);
});

test('an unknown address shows the site\'s own not-found page', function () {
    $this->get('/no-such-page')
        ->assertNotFound()
        ->assertSeeInOrder(['<h1', 'Page not found', '</h1>'], false)
        ->assertSee('href="'.route('home').'"', false);
});

test('the footer shows contact links that have an address', function () {
    Cv::current()->update(['links' => [
        ['label' => 'GitHub', 'text' => 'linked-profile', 'url' => 'https://example.com/profile'],
        ['label' => 'LinkedIn', 'text' => 'unlinked-profile', 'url' => null],
    ]]);

    $footer = str($this->get(route('projects'))->getContent())->after('<footer')->before('</footer>');

    expect((string) $footer)
        ->toContain('href="https://example.com/profile"')
        ->toContain('GitHub')
        ->not->toContain('LinkedIn');
});

test('the footer shows the credit and disclaimer, with safe links', function () {
    Cv::current()->update([
        'footer_credit' => '<p>Built with <a href="https://laravel.com">Laravel</a>.<script>alert(1)</script></p>',
        'footer_disclaimer' => '<p>Opinions are my own. <a href="javascript:alert(1)">Bad</a></p>',
    ]);

    $footer = (string) str($this->get(route('notes'))->getContent())->after('<footer')->before('</footer>');

    expect($footer)
        ->toContain('Built with <a href="https://laravel.com">Laravel</a>.')
        ->not->toContain('<script')
        ->not->toContain('alert(1)')
        ->toContain('Opinions are my own.')
        ->not->toContain('javascript:');
});

test('the footer leaves out an empty credit and disclaimer', function () {
    Cv::current()->update(['footer_credit' => null, 'footer_disclaimer' => '<p></p>']);

    $footer = (string) str($this->get(route('notes'))->getContent())->after('<footer')->before('</footer>');

    expect(substr_count($footer, '<p'))->toBe(1, 'Only the copyright line should remain.');
});
