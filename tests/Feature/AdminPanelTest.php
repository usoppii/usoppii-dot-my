<?php

use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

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

test('signing out ends the session', function () {
    $this->actingAs(User::factory()->create())
        ->post('/admin/logout')
        ->assertRedirect();

    $this->assertGuest();
});
