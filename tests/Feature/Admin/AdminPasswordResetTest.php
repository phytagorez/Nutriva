<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Inertia\Testing\AssertableInertia as Assert;

test('forgot password uses the admin auth page', function () {
    $this->get(route('password.request'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/auth/ForgotPassword')
        ->has('status')
    );
});

test('password reset email contains the correct recipient and localized link', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => strtoupper($user->email)])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', __('passwords.sent'));

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        $mail = $notification->toMail($user);

        expect($mail->subject)->toBe('Atur ulang kata sandi Nutriva')
            ->and($mail->actionText)->toBe('Atur ulang kata sandi')
            ->and($mail->actionUrl)->toContain('/reset-password/'.$notification->token)
            ->and($mail->actionUrl)->toContain('email='.urlencode($user->email));

        $this->get($mail->actionUrl)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('admin/auth/ResetPassword')
            ->where('email', $user->email)
            ->where('token', $notification->token)
        );

        return true;
    });
});

test('invalid emails are rejected without a notification', function (array $payload) {
    Notification::fake();

    $this->post(route('password.email'), $payload)->assertSessionHasErrors('email');
    Notification::assertNothingSent();
})->with([
    'missing' => [[]],
    'malformed' => [['email' => 'invalid-email']],
    'unknown' => [['email' => 'unknown@example.com']],
]);

test('repeated reset requests are throttled', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])->assertSessionHasNoErrors();
    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHasErrors(['email' => __('passwords.throttled')]);

    Notification::assertSentToTimes($user, ResetPassword::class, 1);
});

test('reset saves a hashed password and consumes the token', function () {
    $user = User::factory()->create();
    $payload = [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'Nutriva-new-password-2026',
        'password_confirmation' => 'Nutriva-new-password-2026',
    ];

    $this->post(route('password.update'), $payload)
        ->assertSessionHasNoErrors()->assertRedirect(route('login'))
        ->assertSessionHas('status', __('passwords.reset'));

    expect(Hash::check($payload['password'], $user->fresh()->password))->toBeTrue();
    $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    $this->post(route('password.update'), $payload)->assertSessionHasErrors('email');

    $this->post(route('login.store'), ['email' => $user->email, 'password' => $payload['password']])
        ->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticatedAs($user);
});

test('expired tokens cannot change the password', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);
    $this->travel(61)->minutes();

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'Nutriva-new-password-2026',
        'password_confirmation' => 'Nutriva-new-password-2026',
    ])->assertSessionHasErrors(['email' => __('passwords.token')]);

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

test('mismatched confirmation leaves the password and reset token intact', function () {
    $user = User::factory()->create();

    $this->post(route('password.update'), [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'Nutriva-new-password-2026',
        'password_confirmation' => 'different-password',
    ])->assertSessionHasErrors('password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
    $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
});
