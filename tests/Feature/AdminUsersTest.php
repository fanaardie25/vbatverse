<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use DatabaseTransactions;

    public function test_panel_is_restricted_to_active_admins(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
        $this->actingAs(User::factory()->create())->get('/admin/users')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create(['is_active' => false]))->get('/admin/users')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/admin/users')->assertOk();
    }

    private function enterPanel(): User
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        return $admin;
    }

    public function test_admin_can_list_create_and_update_without_replacing_password(): void
    {
        $admin = $this->enterPanel();
        $email = fake()->safeEmail();
        $data = ['name' => 'Siswa Contoh', 'email' => $email, 'role' => 'student', 'is_active' => true, 'password' => 'Contoh-Test-1234', 'password_confirmation' => 'Contoh-Test-1234'];
        Livewire::test(CreateUser::class)->fillForm($data)->call('create')->assertHasNoFormErrors();
        $student = User::whereEmail($email)->firstOrFail();
        $this->assertTrue(password_verify('Contoh-Test-1234', $student->password));
        Livewire::test(ListUsers::class)->assertCanSeeTableRecords([$admin, $student]);
        Livewire::test(CreateUser::class)->fillForm($data)->call('create')->assertHasFormErrors(['email' => 'unique']);
        Livewire::test(EditUser::class, ['record' => $student->id])
            ->fillForm(['name' => 'Nama Baru', 'is_active' => false])->call('save')->assertHasNoFormErrors();
        $updated = $student->fresh();
        $this->assertSame('Nama Baru', $updated->name);
        $this->assertFalse($updated->is_active);
        $this->assertSame($student->password, $updated->password);
    }

    public function test_last_active_admin_cannot_be_demoted_or_disabled(): void
    {
        $admin = $this->enterPanel();
        User::factory()->admin()->create(['is_active' => false]);
        foreach ([['role' => 'student'], ['is_active' => false]] as $change) {
            Livewire::test(EditUser::class, ['record' => $admin->id])
                ->fillForm($change)->call('save')->assertHasFormErrors([array_key_first($change)]);
            $this->assertTrue($admin->fresh()->isActiveAdmin());
        }
    }

    public function test_admin_can_change_another_admin_to_student(): void
    {
        $this->enterPanel();
        $other = User::factory()->admin()->create();
        Livewire::test(EditUser::class, ['record' => $other->id])
            ->fillForm(['role' => 'student'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('student', $other->fresh()->role);
    }
}
