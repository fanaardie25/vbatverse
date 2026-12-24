<?php

namespace Tests\Feature;

use App\Actions\SaveUser;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ConcurrentAdminTest extends TestCase
{
    public function test_two_admins_cannot_both_remove_their_own_admin_role(): void
    {
        // Committed fixtures must be visible to both connections. Remove only these two IDs.
        $this->assertFalse(User::where('role', 'admin')->where('is_active', true)->exists(), 'Gunakan database tes khusus tanpa admin tetap.');
        config(['database.connections.contender' => config('database.connections.mysql')]);
        $first = DB::connection('mysql');
        $second = DB::connection('contender');
        $this->assertSame('vbatverse_testing', $second->scalar('SELECT DATABASE()'));
        $this->assertNotSame($first->scalar('SELECT CONNECTION_ID()'), $second->scalar('SELECT CONNECTION_ID()'));
        $second->statement('SET SESSION innodb_lock_wait_timeout = 1');
        $ids = [];
        $demote = function (User $user) {
            $this->actingAs($user);
            app(SaveUser::class)->handle($user, $user->only('name', 'email', 'is_active') + ['role' => 'student']);
        };

        try {
            $one = User::factory()->admin()->create();
            $ids[] = $one->id;
            $two = User::factory()->admin()->create();
            $ids[] = $two->id;
            $first->beginTransaction();
            $demote($one);
            DB::setDefaultConnection('contender');

            try {
                $demote($two);
                $this->fail('Perubahan kedua harus menunggu transaksi pertama.');
            } catch (QueryException $exception) {
                $this->assertSame(1205, $exception->errorInfo[1]);
            }

            $first->commit();
            try {
                $demote($two);
                $this->fail('Admin aktif terakhir tidak boleh diturunkan.');
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('data.role', $exception->errors());
            }
            $this->assertSame('student', $one->fresh()->role);
            $this->assertTrue($two->fresh()->isActiveAdmin());
        } finally {
            DB::setDefaultConnection('mysql');
            DB::purge('contender');
            $first->rollBack(0);
            $first->table('users')->whereIn('id', $ids)->delete();
        }
    }
}
