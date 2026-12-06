<?php

namespace Tests\Feature;

use App\Models\IdempotencyKey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class IdempotencyKeyPruneTest extends TestCase
{
    use RefreshDatabase;

    public function test_old_idempotency_keys_are_pruned_and_recent_ones_are_kept(): void
    {
        $user = User::factory()->create();

        $old = IdempotencyKey::create(['user_id' => $user->id, 'key' => 'lama', 'request_hash' => 'x']);
        $old->forceFill(['created_at' => Carbon::now()->subHours(25)])->save();

        $recent = IdempotencyKey::create(['user_id' => $user->id, 'key' => 'baru', 'request_hash' => 'y']);

        $this->artisan('model:prune', ['--model' => IdempotencyKey::class])->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertModelExists($recent);
    }
}
