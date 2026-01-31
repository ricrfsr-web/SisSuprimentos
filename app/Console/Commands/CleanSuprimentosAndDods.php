<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanSuprimentosAndDods extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clean:suprimentos-dods {--confirm}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Limpa todos os dados de suprimentos e DODs, reiniciando as contagens. Use --confirm para executar sem confirmação.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('confirm')) {
            $this->warn('⚠️  AVISO: Você está prestes a deletar TODOS os suprimentos e DODs!');
            $this->info('Dados que serão deletados:');
            $this->line('  • Suprimentos');
            $this->line('  • Saldos');
            $this->line('  • DODs');
            $this->line('  • Itens de DOD');
            $this->line('  • Pesquisas de Preço');
            $this->line('  • Compras');
            $this->line('  • Logs de atividade relacionados');
            $this->newLine();

            if (!$this->confirm('Você tem certeza que deseja continuar?')) {
                $this->info('❌ Operação cancelada.');
                return Command::FAILURE;
            }
        }

        try {
            $this->line('🗑️  Iniciando limpeza de dados...');

            // Desabilitar constraints temporariamente
            DB::statement('SET CONSTRAINTS ALL DEFERRED');

            // Deletar em ordem de dependência (foreign keys)
            $this->deleteTable('pesquisa_precos', 'Pesquisas de Preço');
            $this->deleteTable('dod_items', 'Itens de DOD');
            $this->deleteTable('compras', 'Compras');
            $this->deleteTable('dods', 'DODs');
            $this->deleteTable('saldos', 'Saldos');
            $this->deleteTable('suprimentos', 'Suprimentos');

            // Limpar activity_log relacionado (se existir)
            $this->deleteRelatedActivityLogs();

            // Reset das sequências (postgres)
            $this->resetSequences();

            $this->info('✅ Limpeza concluída com sucesso!');
            $this->newLine();

            // Mostrar contadores atuais
            $this->showCurrentCounts();

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Erro durante a limpeza: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Delete records from a table
     */
    private function deleteTable(string $table, string $description): void
    {
        $count = DB::table($table)->count();
        if ($count > 0) {
            DB::table($table)->truncate();
            $this->line("  ✓ {$description}: {$count} registros deletados");
        } else {
            $this->line("  ○ {$description}: vazio");
        }
    }

    /**
     * Delete related activity logs
     */
    private function deleteRelatedActivityLogs(): void
    {
        if (DB::getSchemaBuilder()->hasTable('activity_log')) {
            $count = DB::table('activity_log')
                ->whereIn('subject_type', ['App\Models\Suprimento', 'App\Models\Dod', 'App\Models\DodItem'])
                ->delete();

            if ($count > 0) {
                $this->line("  ✓ Activity Logs: {$count} registros deletados");
            }
        }
    }

    /**
     * Reset sequences (PostgreSQL)
     */
    private function resetSequences(): void
    {
        $tables = [
            'suprimentos',
            'saldos',
            'dods',
            'dod_items',
            'pesquisa_precos',
            'compras',
        ];

        foreach ($tables as $table) {
            if (DB::getSchemaBuilder()->hasTable($table)) {
                // Tentar resetar a sequência (PostgreSQL)
                try {
                    DB::statement("ALTER SEQUENCE {$table}_id_seq RESTART WITH 1");
                } catch (\Exception $e) {
                    // MySQL usa AUTO_INCREMENT diferente
                    try {
                        DB::statement("ALTER TABLE {$table} AUTO_INCREMENT = 1");
                    } catch (\Exception $e2) {
                        // Ignorar se não for suportado
                    }
                }
            }
        }

        $this->line("  ✓ Sequências reiniciadas");
    }

    /**
     * Show current counts
     */
    private function showCurrentCounts(): void
    {
        $this->info('📊 Contagem atual de registros:');
        $this->line('  Suprimentos: ' . DB::table('suprimentos')->count());
        $this->line('  Saldos: ' . DB::table('saldos')->count());
        $this->line('  DODs: ' . DB::table('dods')->count());
        $this->line('  Itens de DOD: ' . DB::table('dod_items')->count());
        $this->line('  Pesquisas de Preço: ' . DB::table('pesquisa_precos')->count());
        $this->line('  Compras: ' . DB::table('compras')->count());
    }
}
