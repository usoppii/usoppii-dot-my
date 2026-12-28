<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    config(['app.debug' => false]);
    DB::enableQueryLog();
});

test('a server error shows the styled page without using the database', function () {
    Route::get('/broken', fn () => throw new RuntimeException('Broken'));

    $this->get('/broken')
        ->assertStatus(500)
        ->assertSee('<title>Something went wrong</title>', false)
        ->assertSee('Go to the CV')
        ->assertDontSee('Broken');

    expect(DB::getQueryLog())->toBe([]);
});

test('maintenance shows the styled page without using the database', function () {
    Route::get('/updating', fn () => abort(503));

    $this->get('/updating')
        ->assertStatus(503)
        ->assertSee('<title>Down for a short update</title>', false);

    expect(DB::getQueryLog())->toBe([]);
});
