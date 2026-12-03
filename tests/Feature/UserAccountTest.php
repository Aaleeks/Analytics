<?php

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use App\Models\User;

beforeEach(function (): void {
    $this->withoutVite();
});

test('a visitor can register and an analytic is recorded', function (): void {
    $response = $this->post(route('register.store'), [
        'name' => 'Ana López',
        'email' => 'ana@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('products.index'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'ana@example.com')->firstOrFail();

    expect(Analytic::query()->where('key', AnalyticKey::UserRegistered->value)->where('user_id', $user->id)->exists())->toBeTrue();
});

test('a user can log in with valid credentials', function (): void {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('products.index'));

    $this->assertAuthenticatedAs($user);
    expect(Analytic::query()->where('key', AnalyticKey::UserLoggedIn->value)->count())->toBe(1);
});

test('a user cannot log in with a wrong password', function (): void {
    $user = User::factory()->create();

    $this->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertRedirect(route('login'))->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a user can update their profile data', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('profile.update'), [
        'name' => 'Nombre Nuevo',
        'email' => $user->email,
        'city' => 'Sevilla',
    ])->assertRedirect(route('profile.edit'));

    expect($user->fresh())
        ->name->toBe('Nombre Nuevo')
        ->city->toBe('Sevilla');

    expect(Analytic::query()->where('key', AnalyticKey::UserUpdated->value)->count())->toBe(1);
});

test('a user can delete their account with the current password', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->delete(route('profile.destroy'), [
        'current_password' => 'password',
    ])->assertRedirect(route('products.index'));

    $this->assertGuest();
    expect(User::query()->find($user->id))->toBeNull();
    expect(Analytic::query()->where('key', AnalyticKey::UserDeleted->value)->count())->toBe(1);
});

test('a user cannot delete their account with a wrong password', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->delete(route('profile.destroy'), [
        'current_password' => 'wrong-password',
    ])->assertSessionHasErrors('current_password');

    expect(User::query()->find($user->id))->not->toBeNull();
});
