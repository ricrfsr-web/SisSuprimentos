<?php
namespace Tests\Feature\Controllers;

use App\Models\Dod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_timeline_publica_responde()
    {
        $user = User::factory()->create(['role' => 'demandante']);
        Dod::factory()->create(['user_id' => $user->id]);

        $this->get(route('public.timeline'))
            ->assertStatus(200);
    }
}
