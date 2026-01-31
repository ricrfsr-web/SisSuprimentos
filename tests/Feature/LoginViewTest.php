<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_view_shows_info_flash()
    {
        $this->get(route('login'))->assertStatus(200);

        $this->withSession(['info' => 'Token criado. Token: ABC123'])->get(route('login'))
            ->assertStatus(200)
            ->assertSee('Token criado. Token: ABC123');
    }
}
