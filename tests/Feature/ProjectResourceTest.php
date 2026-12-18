<?php

use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('the owner can add a project, which starts as a draft at the end of the list', function () {
    Project::factory()->create(['sort_order' => 5]);

    Livewire::test(CreateProject::class)
        ->fillForm([
            'title' => 'Shop Rebuild',
            'slug' => 'shop-rebuild',
            'summary' => 'Rebuilt a shop in Laravel.',
            'year' => 2026,
            'tech' => ['Laravel', 'MariaDB'],
            'live_url' => 'https://example.com',
            'body' => '## Notes',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect();

    $project = Project::query()->where('slug', 'shop-rebuild')->sole();

    expect($project->tech)->toBe(['Laravel', 'MariaDB'])
        ->and($project->is_published)->toBeFalse()
        ->and($project->sort_order)->toBe(6);
});

test('the form rejects missing, duplicate and unsafe values', function () {
    Project::factory()->create(['slug' => 'taken']);

    Livewire::test(CreateProject::class)
        ->fillForm([
            'title' => null,
            'slug' => 'taken',
            'summary' => str_repeat('a', 201),
            'live_url' => 'javascript:alert(1)',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'title' => 'required',
            'slug' => 'unique',
            'summary' => 'max',
            'live_url',
        ]);

    expect(Project::query()->count())->toBe(1);
});

test('the owner can edit a project and keep its web address', function () {
    $project = Project::factory()->create(['slug' => 'shop-rebuild']);

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->fillForm(['title' => 'New Title', 'is_published' => true])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($project->fresh())
        ->title->toBe('New Title')
        ->slug->toBe('shop-rebuild')
        ->is_published->toBeTrue();
});

test('dragging rows sets the public order', function () {
    [$first, $second, $third] = Project::factory()->published()->count(3)->create();

    Livewire::test(ListProjects::class)
        ->call('reorderTable', [$third->id, $first->id, $second->id]);

    expect(Project::query()->published()->pluck('id')->all())
        ->toBe([$third->id, $first->id, $second->id]);
});
