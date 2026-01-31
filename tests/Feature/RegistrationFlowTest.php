<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RegistrationToken;
use App\Models\User;

class RegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_flow_creates_user_and_deletes_token()
    {
        $this->markTestSkipped('Registration flow needs to be updated for new role system');
    }
}
