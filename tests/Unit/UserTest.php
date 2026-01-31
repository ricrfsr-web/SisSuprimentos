<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_is_last_admin_true_when_single_admin_via_role()
    {
        $this->artisan('migrate', ['--force' => true]);

        $user = User::factory()->create(['role' => 'admin']);
        $this->assertTrue($user->isLastAdmin());
    }

    public function test_is_last_admin_false_when_multiple_admins()
    {
        $this->artisan('migrate', ['--force' => true]);

        $u1 = User::factory()->create(['role' => 'admin']);
        $u2 = User::factory()->create(['role' => 'admin']);

        $this->assertFalse($u1->isLastAdmin());
        $this->assertFalse($u2->isLastAdmin());
    }
}
