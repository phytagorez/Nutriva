<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('login renders the admin page', function () {
    $this->get(route('login'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/auth/Login')
        ->has('canResetPassword')
    );
});

test('public registration is disabled', function () {
    $this->get('/register')->assertNotFound();
    $this->post('/register', [
        'name' => 'Visitor',
        'email' => 'visitor@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();
    $this->assertDatabaseCount('users', 0);
});

test('accounts without an admin role cannot log in', function () {
    $user = User::factory()->create(['role' => null]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('existing sessions without an admin role cannot access protected pages', function (string $route) {
    $this->actingAs(User::factory()->create(['role' => null]))
        ->get(route($route))->assertForbidden();
})->with(['dashboard', 'profile.edit', 'appearance.edit']);

test('role cannot be assigned through a profile payload', function () {
    $user = new User;
    $user->fill(['name' => 'Owner', 'role' => 'admin']);

    expect($user->role)->toBeNull();
});

test('new database accounts do not receive admin access by default', function () {
    $user = User::create([
        'name' => 'Visitor',
        'email' => 'visitor@example.com',
        'password' => 'password',
    ]);

    expect($user->fresh()->isAdmin())->toBeFalse();
});

test('authenticated admins are redirected away from login', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('login'))->assertRedirect(route('dashboard'));
});

test('login requires credentials', function () {
    $this->post(route('login.store'), [])->assertSessionHasErrors(['email', 'password']);
    $this->assertGuest();
});
