<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\EmailVerificationCodeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Test-Only-Password-2026!',
            'password_confirmation' => 'Test-Only-Password-2026!',
            'account_type' => 'student',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect(route('verification.code.notice'));
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->hasVerifiedEmail());
        $response->assertSessionMissing('dev_verification_code');
        Notification::assertSentTo($user, EmailVerificationCodeNotification::class,
            fn ($notification) => Hash::check($notification->code, $user->email_verification_code));
    }
}
