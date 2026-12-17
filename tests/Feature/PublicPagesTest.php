<?php

beforeEach(function () {
    $this->withoutVite();
});

test('each public page loads and marks itself as current in the navigation', function (string $route, string $heading) {
    config(['cv.name' => 'Test Person']);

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
    config(['cv.links' => [
        ['label' => 'GitHub', 'text' => 'linked-profile', 'url' => 'https://example.com/profile'],
        ['label' => 'LinkedIn', 'text' => 'unlinked-profile', 'url' => null],
    ]]);

    $response = $this->get(route('home'));

    $response->assertSee('href="https://example.com/profile"', false)->assertSee('unlinked-profile');
    expect($response->getContent())->not->toMatch('/<a[^>]*>\s*unlinked-profile/');
});
