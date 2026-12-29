<?php

use App\Models\Cv;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

beforeEach(function () {
    $this->withoutVite();
    Cv::current()->update(['name' => 'Sam Rivera']);
});

/**
 * The og:image address a page shares.
 */
function sharedImage(string $address): string
{
    preg_match('/<meta property="og:image" content="([^"]+)">/', test()->get($address)->getContent(), $match);

    return html_entity_decode($match[1]);
}

test('pages share the official photo as a square image when there is one', function () {
    $disk = Storage::fake('public');
    Cv::current()->update(['photo' => 'cv/official.jpg']);

    $this->get(route('notes'))->assertSeeInOrder([
        '<meta property="og:image" content="'.$disk->url('cv/official.jpg').'">',
        '<meta property="og:image:width" content="600">',
        '<meta property="og:image:height" content="600">',
        '<meta property="og:image:alt" content="Sam Rivera">',
        '<meta name="twitter:card" content="summary">',
    ], false);
});

test('a project\'s first screenshot comes before the photo', function () {
    $disk = Storage::fake('public');
    Cv::current()->update(['photo' => 'cv/official.jpg']);
    $project = Project::factory()->published()->create(['screenshots' => [['path' => 'projects/home.png', 'alt' => 'Home page']]]);

    expect(sharedImage(route('projects.show', $project)))->toBe($disk->url('projects/home.png'));
});

test('without a photo, pages share a drawn 1200 by 630 card', function () {
    $this->get(route('notes'))->assertSeeInOrder([
        '<meta property="og:image:width" content="1200">',
        '<meta property="og:image:height" content="630">',
        '<meta property="og:image:alt" content="Notes">',
        '<meta name="twitter:card" content="summary_large_image">',
    ], false);

    $response = $this->get(sharedImage(route('notes')))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');

    expect(getimagesizefromstring($response->getContent()))->toMatchArray([0 => 1200, 1 => 630]);
});

test('a card address the site did not sign is refused', function (string $address) {
    $this->get($address)->assertForbidden();
})->with([
    'unsigned' => '/share-card.png?title=Anything',
    'edited title' => fn (): string => str_replace('title=Notes', 'title=Hacked', URL::signedRoute('share-card', ['title' => 'Notes'], absolute: false)),
]);
