<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use DatabaseTransactions;

    public function test_registration_ignores_forged_role_and_logout_ends_session(): void
    {
        $this->get('/register')->assertOk()->assertSee('Daftar');
        $email = fake()->safeEmail();
        $this->post('/register', [
            'name' => 'Siswa', 'email' => $email, 'role' => 'admin', 'is_active' => false,
            'password' => 'Example-1234', 'password_confirmation' => 'Example-1234',
        ])->assertRedirect('/profile');
        $user = User::whereEmail($email)->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->is_active);
        $this->assertSame('student', $user->role);
        $this->get('/profile')->assertOk()->assertSee('Siswa');
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_inactive_account_cannot_log_in_or_continue_a_session(): void
    {
        $user = User::factory()->create(['is_active' => false]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->actingAs($user)->get('/profile')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_and_sensitive_profile_changes_require_current_password_and_unique_email(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/profile');
        $this->assertAuthenticatedAs($user);
        $this->patch('/profile', ['name' => 'Ari', 'email' => $other->email])->assertSessionHasErrors('email');
        $email = fake()->safeEmail();
        $data = ['name' => 'Ari', 'email' => $email, 'password' => 'Sandi-Baru-123', 'password_confirmation' => 'Sandi-Baru-123'];
        $this->patch('/profile', $data)->assertSessionHasErrors('current_password');
        $this->patch('/profile', $data + ['current_password' => 'password'])->assertRedirect('/profile');
        $user->refresh();
        $this->assertSame($email, $user->email);
        $this->assertNull($user->email_verified_at);
        $this->assertTrue(Hash::check('Sandi-Baru-123', $user->password));
    }

    public function test_reset_link_is_private_and_can_be_used_only_once(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
        $notification = Notification::sent($user, ResetPassword::class)->first();
        $this->assertNotNull($notification);
        $this->get('/reset-password/'.$notification->token.'?email='.urlencode($user->email))->assertOk();
        $data = ['email' => $user->email, 'token' => $notification->token, 'password' => 'Reset-Sandi-123', 'password_confirmation' => 'Reset-Sandi-123'];
        $this->post('/reset-password', $data)->assertRedirect('/login');
        $this->assertTrue(Hash::check('Reset-Sandi-123', $user->fresh()->password));
        $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    }

    public function test_login_is_rate_limited(): void
    {
        $data = ['email' => fake()->safeEmail(), 'password' => 'invalid'];
        foreach (range(1, 5) as $attempt) {
            $this->post('/login', $data)->assertSessionHasErrors('email');
        }
        $this->post('/login', $data)->assertTooManyRequests();
    }

    public function test_unavailable_smtp_does_not_disclose_accounts_or_leave_a_reset_token(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.url' => null,
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.port' => 1,
            'mail.mailers.smtp.timeout' => 1,
        ]);
        $user = User::factory()->create();
        $this->from('/forgot-password')->post('/forgot-password', ['email' => fake()->safeEmail()])
            ->assertRedirect('/forgot-password')->assertSessionHas('status');
        $message = session('status');
        $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect('/forgot-password')->assertSessionHas('status', $message);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }
}
