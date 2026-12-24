<?php

use App\Models\Project;

beforeEach(function () {
    $this->withoutVite();
});

test('the CV lists up to 3 published projects picked for it, in the owner\'s order', function () {
    Project::factory()->published()->create(['title' => 'Second Pick', 'is_featured' => true, 'sort_order' => 2]);
    Project::factory()->published()->create(['title' => 'First Pick', 'is_featured' => true, 'sort_order' => 1]);
    Project::factory()->published()->create(['title' => 'Third Pick', 'is_featured' => true, 'sort_order' => 3]);
    Project::factory()->published()->create(['title' => 'Fourth Pick', 'is_featured' => true, 'sort_order' => 4]);
    Project::factory()->published()->create(['title' => 'Not Picked', 'sort_order' => 5]);
    Project::factory()->create(['title' => 'Picked Draft', 'is_featured' => true, 'sort_order' => 0]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Selected projects', 'First Pick', 'Second Pick', 'Third Pick', 'Experience'])
        ->assertDontSee('Fourth Pick')
        ->assertDontSee('Not Picked')
        ->assertDontSee('Picked Draft')
        ->assertSee('href="'.route('projects').'"', false);
});

test('the CV has no selected projects section when none are picked', function () {
    Project::factory()->published()->create();

    $this->get(route('home'))->assertOk()->assertDontSee('Selected projects');
});

test('the CV has a print button that stays hidden until the script shows it', function () {
    $this->get(route('home'))
        ->assertSee('<button type="button" data-print hidden', false);
});
