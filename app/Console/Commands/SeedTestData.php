<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Suprimento;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\Compra;

class SeedTestData extends Command
{
    protected $signature = 'db:seed-tests';
    protected $description = 'Semeia múltiplos suprimentos e DODs para testes manuais';

    public function handle()
    {
        $this->info('Gerando dados de teste...');

        DB::beginTransaction();
        try {
            // Garante existência de alguns usuários com papéis esperados
            $supridos = User::where('role','suprido')->get();
            if ($supridos->isEmpty()) {
                $supridos = collect();
                $supridos->push(User::factory()->create(['name' => 'Suprido A', 'email' => 'supridoA@example.test','role'=>'suprido']));
                $supridos->push(User::factory()->create(['name' => 'Suprido B', 'email' => 'supridoB@example.test','role'=>'suprido']));
            }

            $demandante = User::where('role','demandante')->first() ?? User::factory()->create(['name'=>'Demandante','email'=>'demandante@example.test','role'=>'demandante']);

            foreach ($supridos as $i => $suprido) {
                // cria 2 suprimentos por suprido em diferentes estágios
                $s1 = Suprimento::create([
                    'user_id' => $suprido->id,
                    'processo_mae' => "PROC-{$suprido->id}-1",
                    'valor_total' => 10000 + ($i*1000),
                    'status' => 'ativo',
                ]);
                $s2 = Suprimento::create([
                    'user_id' => $suprido->id,
                    'processo_mae' => "PROC-{$suprido->id}-2",
                    'valor_total' => 5000 + ($i*500),
                    'status' => $i % 2 == 0 ? 'em_prestacao' : 'novo',
                ]);

                // cria alguns DODs vinculados a s1 e s2
                for ($k=0;$k<3;$k++) {
                    $dod = Dod::create([
                        'user_id' => $demandante->id,
                        'suprimento_id' => $k % 2 === 0 ? $s1->id : $s2->id,
                        'status' => $k === 0 ? 'aprovado_para_compra' : ($k==1? 'comprado' : 'finalizado'),
                        'objeto' => 'Pedido de material teste ' . ($k+1),
                        'justificativa' => 'Justificativa automática para teste',
                    ]);

                    // itens
                    for ($m=0;$m<2;$m++) {
                        $item = DodItem::create([
                            'dod_id' => $dod->id,
                            'descricao' => "Item {$m} de DOD {$dod->id}",
                            'quantidade' => 1 + $m,
                            'valor_unitario_estimado' => 100 + ($m*50),
                            'codigo_contabil' => '339030'
                        ]);

                        // se DOD comprado ou finalizado, cria Compra
                        if (in_array($dod->status, ['comprado','finalizado'])) {
                            Compra::create([
                                'dod_item_id' => $item->id,
                                'fornecedor_nome' => 'Fornecedor Teste',
                                'fornecedor_cnpj' => '00.000.000/0001-00',
                                'data_compra' => now()->toDateString(),
                                'valor_real' => $item->valor_unitario_estimado * $item->quantidade,
                                'nf_numero' => 'NF-' . rand(1000,9999),
                                'atestado' => ($dod->status === 'finalizado')
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            $this->info('Dados de teste gerados com sucesso.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Erro ao semear dados: ' . $e->getMessage());
        }
    }
}
