<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_user()
    {
        $this->markTestSkipped('Profile system removed - user creation now done through Filament');
    }

    public function test_non_admin_cannot_access_user_management()
    {
        $this->markTestSkipped('Admin user management routes removed - use Filament instead');
    }

    public function test_admin_can_edit_user()
    {
        $this->markTestSkipped('Profile system removed - user editing now done through Filament');
    }

    public function test_admin_cannot_delete_self()
    {
        $this->markTestSkipped('Admin user deletion now managed through Filament');
    }

    public function test_admin_delete_allowed_when_multiple_admins()
    {
        $this->markTestSkipped('Admin user deletion now managed through Filament');
    }

    public function test_controller_prevents_deleting_last_admin_even_if_authorized()
    {
        $this->markTestSkipped('Admin user deletion now managed through Filament');
    }

    /** @test */
    public function test_sandbox_credentials_update_on_user_create_and_delete()
    {
        $this->markTestSkipped('Sandbox credentials feature not implemented in login view');
    }
}
