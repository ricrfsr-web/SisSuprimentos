<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetTestData extends Command
{
    protected $signature = 'db:reset-tests';
    protected $description = 'Limpa dados de DODs, Compras, Prestação, Suprimentos e ActivityLog para testes';

    public function handle()
    {
        $this->info('Resetando dados de teste...');
        try {
            // TRUNCATE com CASCADE e reinício de identity é mais compatível com Postgres
            DB::statement('TRUNCATE compras, dod_items, dods, prestacao_contas, saldos, suprimentos, activity_logs RESTART IDENTITY CASCADE');
            $this->info('Dados de teste limpos com sucesso.');
        } catch (\Exception $e) {
            $this->error('Erro ao limpar dados: ' . $e->getMessage());
        }
    }
}
