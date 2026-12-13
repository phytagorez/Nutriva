<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('owner can be provisioned with a hashed password', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Nama pemilik', 'Pemilik Nutriva')
        ->expectsQuestion('Email', 'OWNER@example.com')
        ->expectsQuestion('Kata sandi (minimal 12 karakter)', 'Nutriva-owner-2026')
        ->expectsQuestion('Ulangi kata sandi', 'Nutriva-owner-2026')
        ->assertSuccessful();

    $user = User::where('email', 'owner@example.com')->firstOrFail();

    expect($user->isAdmin())->toBeTrue()
        ->and($user->hasVerifiedEmail())->toBeTrue()
        ->and(Hash::check('Nutriva-owner-2026', $user->password))->toBeTrue();
});

test('invalid owner details do not create an account', function (string $email, string $password, string $confirmation) {
    $this->artisan('admin:create')
        ->expectsQuestion('Nama pemilik', 'Pemilik Nutriva')
        ->expectsQuestion('Email', $email)
        ->expectsQuestion('Kata sandi (minimal 12 karakter)', $password)
        ->expectsQuestion('Ulangi kata sandi', $confirmation)
        ->assertFailed();

    $this->assertDatabaseCount('users', 0);
})->with([
    'invalid email' => ['invalid', 'Nutriva-owner-2026', 'Nutriva-owner-2026'],
    'short password' => ['owner@example.com', 'short', 'short'],
    'mismatched confirmation' => ['owner@example.com', 'Nutriva-owner-2026', 'different-password'],
]);

test('provisioning cannot replace an existing account', function () {
    $user = User::factory()->create(['email' => 'owner@example.com']);

    $this->artisan('admin:create')
        ->expectsQuestion('Nama pemilik', 'Another owner')
        ->expectsQuestion('Email', $user->email)
        ->expectsQuestion('Kata sandi (minimal 12 karakter)', 'Nutriva-owner-2026')
        ->expectsQuestion('Ulangi kata sandi', 'Nutriva-owner-2026')
        ->assertFailed();

    $this->assertDatabaseCount('users', 1);
    expect($user->fresh()->name)->toBe($user->name);
});
