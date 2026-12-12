<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\EmailVerificationCodeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $role, bool $verified = true): User
    {
        $user = User::factory()->create(['role' => $role, 'status' => 'active', 'email_verified_at' => $verified ? now() : null]);
        return $user;
    }

    public function test_verified_admins_go_to_admin_dashboard(): void
    {
        foreach (['admin', 'super_admin'] as $role) {
            $user = $this->account($role);
            $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
            $this->post('/logout');
        }
    }

    public function test_student_cannot_enter_admin_dashboard(): void
    {
        $user = $this->account('student');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard', absolute: false));
        $this->get('/admin')->assertForbidden();
    }

    public function test_unverified_admin_must_verify_before_admin_access(): void
    {
        Notification::fake();
        $user = $this->account('super_admin', false);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('verification.code.notice'));
        $this->get('/admin')->assertRedirect(route('verification.notice'));
        $this->from(route('verification.code.notice'))->post('/verify-code/resend')
            ->assertSessionHasNoErrors()->assertRedirect(route('verification.code.notice'))
            ->assertSessionHas('success')->assertSessionMissing('dev_verification_code');
        Notification::assertSentTo($user, EmailVerificationCodeNotification::class);
        $notification = Notification::sent($user, EmailVerificationCodeNotification::class)->last();
        $this->assertTrue(Hash::check($notification->code, $user->fresh()->email_verification_code));
        $this->from(route('verification.code.notice'))->post('/verify-code', ['code' => '000000'])
            ->assertSessionHasErrors('code');
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->post('/verify-code', ['code' => $notification->code])
            ->assertRedirect(route('admin.dashboard'))->assertSessionHas('success');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertNull($user->fresh()->email_verification_code);
    }

    public function test_suspended_admin_cannot_enter_admin_dashboard(): void
    {
        $user = $this->account('admin');
        $user->forceFill(['status' => 'suspended'])->save();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }
}
