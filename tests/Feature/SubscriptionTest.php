<?php

namespace Tests\Feature;

use App\Actions\ManageSubscription;
use App\Filament\Resources\SubscriptionPlans\Pages\ManageSubscriptionPlans;
use App\Filament\Resources\Subscriptions\Pages\ManageSubscriptions;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_retries_do_not_duplicate_and_month_end_is_clamped_in_jakarta(): void
    {
        $this->travelTo('2027-01-30 20:00:00');
        $this->actingAs($admin = User::factory()->admin()->create());
        $student = User::factory()->create();
        $plan = SubscriptionPlan::factory()->create();
        $service = app(ManageSubscription::class);
        $id = (string) Str::uuid();
        $period = $service->activate($student, $plan, $id);
        $this->assertSame($period->id, $service->activate($student, $plan, $id)->id);
        $this->assertSame($admin->id, $period->activated_by);
        $this->assertSame('2027-02-27 20:00:00', $period->ends_at->toDateTimeString());
        $this->assertTrue($student->hasActiveSubscription());
        $this->travelTo($period->ends_at);
        $this->assertFalse($student->hasActiveSubscription());
    }

    public function test_renewal_appends_and_revocation_cancels_future_access(): void
    {
        $this->actingAs($admin = User::factory()->admin()->create());
        $student = User::factory()->create();
        $plan = SubscriptionPlan::factory()->create();
        $service = app(ManageSubscription::class);
        $first = $service->activate($student, $plan, (string) Str::uuid());
        $next = $service->activate($student, $plan, (string) Str::uuid());
        $this->assertTrue($next->starts_at->equalTo($first->ends_at));
        $service->revoke($first, 'Uji pencabutan');
        $this->assertSame($admin->id, $next->fresh()->revoked_by);
        $this->assertSame('Uji pencabutan', $first->fresh()->reason);
        $this->assertFalse($student->hasActiveSubscription());
        $this->travelTo($next->starts_at);
        $this->assertFalse($student->hasActiveSubscription());
    }

    public function test_unauthorized_or_invalid_activation_is_refused(): void
    {
        $student = User::factory()->create();
        $plan = SubscriptionPlan::factory()->create();
        $this->actingAs($student)->get('/admin/subscriptions')->assertForbidden();
        $this->assertThrows(fn () => app(ManageSubscription::class)->activate($student, $plan, (string) Str::uuid()), AuthorizationException::class);
        $this->actingAs($admin = User::factory()->admin()->create());
        $this->assertThrows(fn () => app(ManageSubscription::class)->activate($admin, $plan, (string) Str::uuid()), ValidationException::class);
        $plan->update(['is_active' => false]);
        $this->assertThrows(fn () => app(ManageSubscription::class)->activate($student, $plan, (string) Str::uuid()), ValidationException::class);
        $this->assertSame(0, $student->subscriptions()->count());
    }

    public function test_admin_can_activate_renew_and_revoke_from_panel(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $student = User::factory()->create();
        Livewire::test(ManageSubscriptionPlans::class)->callAction('create', ['code' => 'contoh', 'name' => 'Contoh', 'price_idr' => 100000, 'is_active' => true])->assertHasNoActionErrors();
        $plan = SubscriptionPlan::whereCode('contoh')->firstOrFail();
        $page = Livewire::test(ManageSubscriptions::class);
        foreach (range(1, 2) as $i) {
            $page->callAction('activate', ['user_id' => $student->id, 'subscription_plan_id' => $plan->id])->assertHasNoActionErrors();
            $this->assertSame($i, $student->subscriptions()->count());
        }
        $this->assertTrue($student->hasActiveSubscription());
        $period = $student->subscriptions()->oldest('id')->first();
        $page->callAction(TestAction::make('revoke')->table($period), ['reason' => 'Contoh'])->assertHasNoActionErrors();
        $this->assertFalse($student->hasActiveSubscription());
    }

    public function test_parallel_activation_waits_for_the_student_lock(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $student = User::factory()->create();
        $plan = SubscriptionPlan::factory()->create();
        $id = (string) Str::uuid();
        $service = app(ManageSubscription::class);
        $first = $service->activate($student, $plan, $id);

        // Fixtures and the first activation remain uncommitted on the test connection.
        config(['database.connections.contender' => config('database.connections.mysql')]);
        $second = DB::connection('contender');
        $this->assertSame('vbatverse_testing', $second->scalar('SELECT DATABASE()'));
        $this->assertNotSame(DB::scalar('SELECT CONNECTION_ID()'), $second->scalar('SELECT CONNECTION_ID()'));
        $second->statement('SET SESSION innodb_lock_wait_timeout = 1');
        try {
            DB::setDefaultConnection('contender');
            $service->activate($student, $plan, $id);
            $this->fail('Aktivasi kedua harus menunggu kunci siswa.');
        } catch (QueryException $exception) {
            $this->assertSame(1205, $exception->errorInfo[1]);
        } finally {
            DB::setDefaultConnection('mysql');
            DB::purge('contender');
        }
        $this->assertSame($first->id, $service->activate($student, $plan, $id)->id);
        $this->assertSame(1, $student->subscriptions()->count());
    }
}
