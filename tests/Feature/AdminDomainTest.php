<?php

use App\Filament\Pages\Dashboard;
use App\Models\Cv;

beforeEach(function () {
    $this->withoutVite();
    config(['app.url' => 'https://samr.dev', 'app.admin_domain' => 'admin.samr.dev']);
});

test('the admin domain home address opens the admin', function () {
    $this->get('https://admin.samr.dev/')->assertRedirect(Dashboard::getUrl());
});

test('public pages on the admin domain go to the same page on the site, even while it is a draft', function () {
    Cv::current()->update(['is_published' => false]);

    $this->get('https://admin.samr.dev/notes?category=laravel')
        ->assertStatus(301)
        ->assertRedirect('https://samr.dev/notes?category=laravel');
});

test('the site address shows the site as usual', function () {
    $this->get('https://samr.dev/projects')->assertOk();
});

test('without an admin domain nothing redirects', function () {
    config(['app.admin_domain' => null]);

    $this->get('https://admin.samr.dev/projects')->assertOk();
});
