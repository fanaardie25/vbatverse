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
use Illuminate\Foundation\Testing\DatabaseTransactions;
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

    public function test_subscription_actions_recheck_admin_when_authority_changes_during_request(): void
    {
        $this->actingAs($admin = User::factory()->admin()->create());
        $student = User::factory()->create();
        $plan = SubscriptionPlan::factory()->create();
        $service = app(ManageSubscription::class);
        $period = $service->activate($student, $plan, (string) Str::uuid());
        User::whereKey($admin->id)->update(['is_active' => false]);
        $this->assertThrows(fn () => $service->activate($student, $plan, (string) Str::uuid()), AuthorizationException::class);
        $this->assertThrows(fn () => $service->revoke($period, 'Uji izin'), AuthorizationException::class);
        $this->assertSame(1, $student->subscriptions()->count());
        $this->assertTrue($student->hasActiveSubscription());
    }

    public function test_stale_revocation_requires_confirmation_for_the_current_period(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $student = User::factory()->create();
        $plan = SubscriptionPlan::factory()->create();
        $service = app(ManageSubscription::class);
        $first = $service->activate($student, $plan, (string) Str::uuid());
        $next = $service->activate($student, $plan, (string) Str::uuid());
        $this->travelTo($first->ends_at);
        $this->assertThrows(fn () => $service->revoke($first, 'Konfirmasi lama'), ValidationException::class);
        $this->assertTrue($student->hasActiveSubscription());
        $service->revoke($next, 'Konfirmasi baru');
        $this->assertFalse($student->hasActiveSubscription());
    }
}
