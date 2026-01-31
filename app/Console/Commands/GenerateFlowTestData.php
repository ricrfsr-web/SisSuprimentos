<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Suprimento;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\Compra;
use App\Models\PrestacaoContas;
use App\Models\Saldo;
use App\Models\ActivityLog;
use App\Models\ConformidadeAnalise;
use Illuminate\Support\Facades\DB;

class GenerateFlowTestData extends Command
{
    protected $signature = 'db:generate-flow-tests';
    protected $description = 'Gera DODs e Suprimentos em diferentes etapas do fluxo com histórico fictício';

    public function handle()
    {
        $this->info('Gerando dados de teste do fluxo completo...');

        try {
            DB::beginTransaction();

            // 1. Buscar usuários por role
            $supridos = User::where('role', 'suprido')->get();
            $demandantes = User::where('role', 'demandante')->get();
            $dicom = User::whereIn('role', ['dicom', 'gestor'])->first();
            $conformidade = User::where('role', 'conformidade')->first();
            $ordenador = User::where('role', 'ordenador')->first();

            if (!$dicom || !$conformidade || !$ordenador) {
                $this->error('Usuários obrigatórios (dicom, conformidade, ordenador) não encontrados.');
                return;
            }

            $statusFlows = [
                'em_analise' => [],
                'aguardando_suprido' => [],
                'comprado' => [],
                'aguardando_conformidade' => [],
                'aguardando_aprovacao' => [],
                'aprovado' => [],
            ];

            // 2. Criar suprimentos e DODs em diferentes etapas para cada suprido
            foreach ($supridos as $suprido) {
                for ($i = 1; $i <= 2; $i++) {
                    // Criar suprimento
                    $suprimento = Suprimento::create([
                        'user_id' => $suprido->id,
                        'processo_mae' => "PROC-" . $suprido->id . "-" . uniqid(),
                        'valor_total' => 50000 + rand(10000, 100000),
                        'status' => 'ativo',
                        'data_inicio' => now()->subDays(30),
                        'data_fim' => now()->addDays(60),
                    ]);

                    // Criar saldos para o suprimento
                    $naturezas = ['3.3.90', '4.4.00', '3.1.90'];
                    foreach ($naturezas as $natureza) {
                        Saldo::create([
                            'suprimento_id' => $suprimento->id,
                            'natureza_despesa' => $natureza,
                            'valor_total' => 30000,
                            'valor_bloqueado' => 0,
                            'valor_executado' => 0,
                        ]);
                    }

                    ActivityLog::create([
                        'loggable_type' => Suprimento::class,
                        'loggable_id' => $suprimento->id,
                        'user_id' => $suprido->id,
                        'action' => 'suprimento_criado',
                        'details' => "Suprimento criado com valor total: {$suprimento->valor_total}",
                        'setor' => $suprido->lotacao ?? null,
                    ]);

                    // Etapa 1: DOD em status 'em_analise'
                    $demandante = $demandantes->random();
                    $dod1 = Dod::create([
                        'user_id' => $demandante->id,
                        'suprimento_id' => $suprimento->id,
                        'objeto' => "Objeto de compra " . uniqid(),
                        'justificativa' => "Justificativa para compra " . rand(1000, 9999),
                        'status' => 'em_analise',
                    ]);

                    DodItem::create([
                        'dod_id' => $dod1->id,
                        'descricao' => 'Item 1 - DOD novo',
                        'quantidade' => 10,
                        'valor_unitario_estimado' => 1500,
                        'codigo_contabil' => '3.3.90.39',
                    ]);

                    ActivityLog::create([
                        'loggable_type' => Dod::class,
                        'loggable_id' => $dod1->id,
                        'user_id' => $demandante->id,
                        'action' => 'dod_criado',
                        'details' => "DOD criado",
                        'setor' => $demandante->lotacao ?? null,
                    ]);

                    // Etapa 2: DOD em status 'aguardando_suprido'
                    $dod2 = Dod::create([
                        'user_id' => $demandantes->random()->id,
                        'suprimento_id' => $suprimento->id,
                        'objeto' => "Objeto aguardando suprido " . uniqid(),
                        'justificativa' => "Justificativa " . rand(1000, 9999),
                        'status' => 'aguardando_suprido',
                    ]);

                    $item2 = DodItem::create([
                        'dod_id' => $dod2->id,
                        'descricao' => 'Item 1 - Aguardando suprido',
                        'quantidade' => 20,
                        'valor_unitario_estimado' => 2000,
                        'codigo_contabil' => '4.4.00.00',
                    ]);

                    ActivityLog::create([
                        'loggable_type' => Dod::class,
                        'loggable_id' => $dod2->id,
                        'user_id' => $dicom->id,
                        'action' => 'dod_analisado_vinculado_suprimento',
                        'details' => "Suprimento: {$suprimento->id}; Suprido: {$suprido->id}",
                        'setor' => $dicom->lotacao ?? null,
                    ]);

                    ActivityLog::create([
                        'loggable_type' => DodItem::class,
                        'loggable_id' => $item2->id,
                        'user_id' => $dicom->id,
                        'action' => 'dod_item_editado',
                        'details' => json_encode([
                            'before' => [],
                            'after' => ['codigo_contabil' => '4.4.00.00']
                        ]),
                        'setor' => $dicom->lotacao ?? null,
                    ]);

                    // Etapa 3: DOD em status 'comprado' (com Compra)
                    $dod3 = Dod::create([
                        'user_id' => $demandantes->random()->id,
                        'suprimento_id' => $suprimento->id,
                        'objeto' => "Objeto comprado " . uniqid(),
                        'justificativa' => "Justificativa " . rand(1000, 9999),
                        'status' => 'comprado',
                    ]);

                    $item3 = DodItem::create([
                        'dod_id' => $dod3->id,
                        'descricao' => 'Item 1 - Comprado',
                        'quantidade' => 15,
                        'valor_unitario_estimado' => 1800,
                        'codigo_contabil' => '3.3.90.39',
                    ]);

                    // Criar compra
                    $compra = Compra::create([
                        'dod_item_id' => $item3->id,
                        'fornecedor_nome' => 'Fornecedor ' . rand(1000, 9999),
                        'fornecedor_cnpj' => '12.345.678/0001-' . str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT),
                        'nf_numero' => 'NF-' . uniqid(),
                        'data_compra' => now()->subDays(5),
                        'valor_real' => 25000,
                        'atestado' => false,
                    ]);

                    ActivityLog::create([
                        'loggable_type' => Dod::class,
                        'loggable_id' => $dod3->id,
                        'user_id' => $suprido->id,
                        'action' => 'compra_registrada',
                        'details' => "NF: {$compra->nf_numero}; Fornecedor: {$compra->fornecedor_nome}",
                        'setor' => $suprido->lotacao ?? null,
                    ]);

                    // Etapa 4: DOD em status 'comprado' com compra ATESTADA
                    $dod4 = Dod::create([
                        'user_id' => $demandantes->random()->id,
                        'suprimento_id' => $suprimento->id,
                        'objeto' => "Objeto com ateste " . uniqid(),
                        'justificativa' => "Justificativa " . rand(1000, 9999),
                        'status' => 'comprado',
                    ]);

                    $item4 = DodItem::create([
                        'dod_id' => $dod4->id,
                        'descricao' => 'Item 1 - Com ateste',
                        'quantidade' => 8,
                        'valor_unitario_estimado' => 3000,
                        'codigo_contabil' => '3.3.90.39',
                    ]);

                    $compra2 = Compra::create([
                        'dod_item_id' => $item4->id,
                        'fornecedor_nome' => 'Fornecedor ' . rand(1000, 9999),
                        'fornecedor_cnpj' => '12.345.678/0001-' . str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT),
                        'nf_numero' => 'NF-' . uniqid(),
                        'data_compra' => now()->subDays(3),
                        'valor_real' => 20000,
                        'atestado' => true,
                        'atestado_por' => $dod4->user_id,
                        'atestado_em' => now()->subDays(2),
                    ]);

                    ActivityLog::create([
                        'loggable_type' => Compra::class,
                        'loggable_id' => $compra2->id,
                        'user_id' => $dod4->user_id,
                        'action' => 'compra_atestada',
                        'details' => "Compra (NF {$compra2->nf_numero}) atestada pelo demandante",
                        'setor' => $demandante->lotacao ?? null,
                    ]);

                    // Etapa 5: Prestação em status 'aguardando_conformidade'
                    $prestacao1 = PrestacaoContas::create([
                        'suprimento_id' => $suprimento->id,
                        'valor_total' => 45000,
                        'status' => 'aguardando_conformidade',
                    ]);

                    $prestacao1->dods()->attach($dod3->id, ['valor_incluido' => 25000]);
                    $prestacao1->dods()->attach($dod4->id, ['valor_incluido' => 20000]);

                    ActivityLog::create([
                        'loggable_type' => PrestacaoContas::class,
                        'loggable_id' => $prestacao1->id,
                        'user_id' => $suprido->id,
                        'action' => 'prestacao_criada_suprimento',
                        'details' => "Prestação criada para suprimento {$suprimento->id}; valor: 45000; dods: {$dod3->id},{$dod4->id}",
                        'setor' => $suprido->lotacao ?? null,
                    ]);

                    // Etapa 6: Prestação em status 'aguardando_aprovacao' (conforme)
                    $prestacao2 = PrestacaoContas::create([
                        'suprimento_id' => $suprimento->id,
                        'valor_total' => 30000,
                        'status' => 'aguardando_aprovacao',
                    ]);

                    $dod5 = Dod::create([
                        'user_id' => $demandantes->random()->id,
                        'suprimento_id' => $suprimento->id,
                        'objeto' => "Objeto para conforme " . uniqid(),
                        'justificativa' => "Justificativa " . rand(1000, 9999),
                        'status' => 'comprado',
                    ]);

                    $item5 = DodItem::create([
                        'dod_id' => $dod5->id,
                        'descricao' => 'Item 1 - Para conformidade',
                        'quantidade' => 10,
                        'valor_unitario_estimado' => 3000,
                        'codigo_contabil' => '3.3.90.39',
                    ]);

                    $compra3 = Compra::create([
                        'dod_item_id' => $item5->id,
                        'fornecedor_nome' => 'Fornecedor ' . rand(1000, 9999),
                        'fornecedor_cnpj' => '12.345.678/0001-' . str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT),
                        'nf_numero' => 'NF-' . uniqid(),
                        'data_compra' => now()->subDays(1),
                        'valor_real' => 30000,
                        'atestado' => true,
                        'atestado_por' => $dod5->user_id,
                        'atestado_em' => now(),
                    ]);

                    $prestacao2->dods()->attach($dod5->id, ['valor_incluido' => 30000]);

                    ConformidadeAnalise::create([
                        'prestacao_id' => $prestacao2->id,
                        'user_id' => $conformidade->id,
                        'resultado' => 'conforme',
                        'observacao' => 'Documentação completa e regular.',
                    ]);

                    ActivityLog::create([
                        'loggable_type' => PrestacaoContas::class,
                        'loggable_id' => $prestacao2->id,
                        'user_id' => $conformidade->id,
                        'action' => 'prestacao_conforme_enviado_ordenador',
                        'details' => 'Conformidade marcou como conforme e encaminhou para ordenadora/aprovação administrativa',
                        'setor' => $conformidade->lotacao ?? null,
                    ]);

                    // Etapa 7: Prestação em status 'aprovado' (aprovada)
                    $prestacao3 = PrestacaoContas::create([
                        'suprimento_id' => $suprimento->id,
                        'valor_total' => 35000,
                        'status' => 'aprovado',
                    ]);

                    $dod6 = Dod::create([
                        'user_id' => $demandantes->random()->id,
                        'suprimento_id' => $suprimento->id,
                        'objeto' => "Objeto finalizado " . uniqid(),
                        'justificativa' => "Justificativa " . rand(1000, 9999),
                        'status' => 'comprado',
                    ]);

                    $item6 = DodItem::create([
                        'dod_id' => $dod6->id,
                        'descricao' => 'Item 1 - Finalizado',
                        'quantidade' => 7,
                        'valor_unitario_estimado' => 5000,
                        'codigo_contabil' => '3.3.90.39',
                    ]);

                    $compra4 = Compra::create([
                        'dod_item_id' => $item6->id,
                        'fornecedor_nome' => 'Fornecedor ' . rand(1000, 9999),
                        'fornecedor_cnpj' => '12.345.678/0001-' . str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT),
                        'nf_numero' => 'NF-' . uniqid(),
                        'data_compra' => now()->subDays(7),
                        'valor_real' => 35000,
                        'atestado' => true,
                        'atestado_por' => $dod6->user_id,
                        'atestado_em' => now()->subDays(6),
                    ]);

                    $prestacao3->dods()->attach($dod6->id, ['valor_incluido' => 35000]);

                    ConformidadeAnalise::create([
                        'prestacao_id' => $prestacao3->id,
                        'user_id' => $conformidade->id,
                        'resultado' => 'conforme',
                        'observacao' => 'Conforme e aprovado.',
                    ]);

                    ActivityLog::create([
                        'loggable_type' => PrestacaoContas::class,
                        'loggable_id' => $prestacao3->id,
                        'user_id' => $ordenador->id,
                        'action' => 'prestacao_aprovada_ordenador',
                        'details' => 'Prestação aprovada pelo ordenador',
                        'setor' => $ordenador->lotacao ?? null,
                    ]);
                }
            }

            DB::commit();

            $this->info('✅ Dados de teste do fluxo gerados com sucesso!');
            $this->info('');
            $this->info('Resumo:');
            $this->info('- DODs: ' . Dod::count());
            $this->info('- Suprimentos: ' . Suprimento::count());
            $this->info('- Compras: ' . Compra::count());
            $this->info('- Prestações: ' . PrestacaoContas::count());
            $this->info('- ActivityLogs: ' . ActivityLog::count());

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Erro ao gerar dados: ' . $e->getMessage());
        }
    }
}
