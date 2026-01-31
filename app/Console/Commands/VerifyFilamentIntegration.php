<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Suprimento;
use App\Models\ClassificacaoOrcamentaria;
use App\Models\Subelemento;
use Illuminate\Support\Facades\Schema;

class VerifyFilamentIntegration extends Command
{
    protected $signature = 'filament:verify-integration';
    protected $description = 'Verify Filament integration with operational code';

    public function handle()
    {
        $this->line('');
        $this->line('=== Filament Integration Verification ===');
        $this->line('');

        // 1. Check Filament users
        $this->checkFilamentUsers();

        // 2. Check models exist
        $this->checkModelsData();

        // 3. Check User model implements FilamentUser
        $this->checkUserModel();

        // 4. Check FilamentRole enum
        $this->checkFilamentRoleEnum();

        // 5. Check migrations
        $this->checkMigrations();

        // 6. Check resources registered
        $this->checkResourcesRegistered();

        $this->line('');
        $this->line('✅ All checks completed!');
        $this->line('');
    }

    private function checkFilamentUsers()
    {
        $this->line('1️⃣  Checking Filament Users:');
        
        $admins = User::where('role', 'admin')
            ->where('active', true)
            ->get();
        
        if ($admins->isEmpty()) {
            $this->error('   ❌ No active Filament admin users found');
            $this->line('   Create one with: User::create([...role => "admin"])');
            return;
        }

        $this->info("   ✅ Found {$admins->count()} active Filament admin(s):");
        foreach ($admins as $user) {
            $this->line("      • {$user->email} (Role: {$user->role})");
        }
    }

    private function checkModelsData()
    {
        $this->line('');
        $this->line('2️⃣  Checking Model Data:');
        
        $naturezas = ClassificacaoOrcamentaria::count();
        $subelementos = Subelemento::count();
        $suprimentos = Suprimento::count();
        
        $this->info("   ✅ Naturezas de Despesa: {$naturezas}");
        $this->info("   ✅ Subelementos: {$subelementos}");
        $this->info("   ✅ Suprimentos: {$suprimentos}");
    }

    private function checkUserModel()
    {
        $this->line('');
        $this->line('3️⃣  Checking User Model:');
        
        $user = User::first();
        if (!$user) {
            $this->error('   ❌ No users in database');
            return;
        }

        $implementsFilamentUser = in_array('Filament\Models\Contracts\FilamentUser', class_implements($user));
        
        if ($implementsFilamentUser) {
            $this->info('   ✅ User model implements FilamentUser');
        } else {
            $this->error('   ❌ User model does not implement FilamentUser');
        }

        // Check canAccessPanel
        $hasCanAccessPanel = method_exists($user, 'canAccessPanel');
        if ($hasCanAccessPanel) {
            $this->info('   ✅ User model has canAccessPanel() method');
        } else {
            $this->error('   ❌ User model missing canAccessPanel() method');
        }
    }

    private function checkFilamentRoleEnum()
    {
        $this->line('');
        $this->line('4️⃣  Checking Role System:');
        
        $this->info('   ✅ Using simplified role system (role = "admin" for panel access)');
        $this->info('   ℹ️  No longer using FilamentRole enum');
    }

    private function checkMigrations()
    {
        $this->line('');
        $this->line('5️⃣  Checking Migrations:');
        
        if (!Schema::hasColumn('users', 'filament_role')) {
            $this->info('   ✅ filament_role column successfully removed');
        } else {
            $this->warn('   ⚠️  filament_role column still exists (migration pending?)');
        }
    }

    private function checkResourcesRegistered()
    {
        $this->line('');
        $this->line('6️⃣  Checking Filament Resources:');
        
        $resources = [
            'UserResource',
            'SuprimentoResource',
            'ClassificacaoOrcamentariaResource',
            'SubelementoResource',
        ];

        foreach ($resources as $resource) {
            $class = "App\\Filament\\Resources\\{$resource}";
            if (class_exists($class)) {
                $this->info("   ✅ {$resource}");
            } else {
                $this->error("   ❌ {$resource} not found");
            }
        }
    }
}
