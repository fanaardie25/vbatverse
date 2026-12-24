<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Panel;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class UserAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_attributes_cannot_grant_privileges(): void
    {
        $data = User::factory()->make()->only('name', 'email');
        $user = User::create($data + ['password' => 'example-password', 'role' => 'admin', 'is_active' => false])->refresh();

        $this->assertSame('student', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertFalse($user->canAccessPanel(Panel::make()->id('admin')));
    }

    public function test_only_active_admins_can_manage_users(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();
        $this->assertTrue($admin->canAccessPanel(Panel::make()->id('admin')));
        $this->assertTrue(Gate::forUser($admin)->allows('update', $student));
        $this->assertFalse(Gate::forUser($student)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($admin)->allows('delete', $student));
        $admin->is_active = false;
        $this->assertFalse($admin->canAccessPanel(Panel::make()->id('admin')));
        $this->assertFalse(Gate::forUser($admin)->allows('create', User::class));
    }

    public function test_interactive_admin_creation_hashes_the_password(): void
    {
        $email = fake()->unique()->safeEmail();
        $this->artisan('vbatverse:admin')
            ->expectsQuestion('Nama', 'Admin Contoh')
            ->expectsQuestion('Email', $email)
            ->expectsQuestion('Kata sandi', 'Example-only-123')
            ->expectsQuestion('Konfirmasi kata sandi', 'Example-only-123')
            ->assertSuccessful();
        $admin = User::whereEmail($email)->firstOrFail();
        $this->assertTrue($admin->isActiveAdmin());
        $this->assertTrue(password_verify('Example-only-123', $admin->password));
    }
}
