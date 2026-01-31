<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ClassificacaoOrcamentaria;
use App\Models\Subelemento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PopularClassificacaoContabil extends Command
{
    protected $signature = 'classificacao:popular {--limpar : Limpa dados anteriores antes de popular}';
    protected $description = 'Popula classificação contábil (elementos e subelementos) a partir dos arquivos CSV';

    public function handle()
    {
        if ($this->option('limpar')) {
            $this->info('Limpando dados anteriores...');
            DB::table('subelementos')->truncate();
            DB::table('classificacoes_orcamentarias')->truncate();
            $this->info('✓ Dados limpos');
        }

        $basePath = base_path();
        $arquivos = [
            '3.3.90.30_material_consumo_UNILA.csv',
            '3.3.90.39_servicos_PJ_UNILA.csv',
        ];

        $totalElementos = 0;
        $totalSubelementos = 0;

        foreach ($arquivos as $arquivo) {
            $caminho = $basePath . '/' . $arquivo;
            
            if (!File::exists($caminho)) {
                $this->warn("Arquivo não encontrado: {$arquivo}");
                continue;
            }

            $this->info("Processando: {$arquivo}");
            
            // Extrair elemento do nome do arquivo (ex: 3.3.90.30)
            preg_match('/(\d\.\d\.\d+\.\d+)/', $arquivo, $matches);
            $elementoFormatado = $matches[1] ?? null;
            
            if (!$elementoFormatado) {
                $this->error("Não foi possível extrair elemento do arquivo: {$arquivo}");
                continue;
            }

            // Converter para formato sem pontos (ex: 339030)
            $elementoNumeros = preg_replace('/\D/', '', $elementoFormatado);
            
            // Criar ou atualizar o elemento na tabela classificacoes_orcamentarias
            $descricaoElemento = $this->getDescricaoElemento($elementoFormatado);
            
            $natureza = ClassificacaoOrcamentaria::updateOrCreate(
                [
                    'codigo' => $elementoFormatado,
                ],
                [
                    'elemento' => $elementoNumeros,
                    'descricao' => $descricaoElemento,
                    'ativo' => true,
                ]
            );
            
            $totalElementos++;
            $this->line("  ✓ Elemento: {$elementoFormatado} - {$descricaoElemento}");

            // Ler CSV e processar subelementos
            $handle = fopen($caminho, 'r');
            
            // Pular cabeçalho
            fgetcsv($handle);
            
            $contador = 0;
            while (($linha = fgetcsv($handle)) !== false) {
                if (count($linha) < 2) continue;
                
                $codigoCompleto = trim($linha[0]); // Ex: 3.3.90.30.01
                $descricao = trim($linha[1]);
                
                // Extrair subelemento (últimos 2 dígitos)
                preg_match('/\.(\d{2})$/', $codigoCompleto, $matchSub);
                $subelementoNumero = $matchSub[1] ?? null;
                
                if (!$subelementoNumero || !$descricao) continue;
                
                Subelemento::updateOrCreate(
                    [
                        'elemento' => $elementoNumeros,
                        'subelemento' => $subelementoNumero,
                    ],
                    [
                        'descricao' => $descricao,
                    ]
                );
                
                $contador++;
                $totalSubelementos++;
            }
            
            fclose($handle);
            $this->line("  ✓ {$contador} subelementos importados");
        }

        $this->newLine();
        $this->info("✓ Importação concluída!");
        $this->info("  Total de elementos: {$totalElementos}");
        $this->info("  Total de subelementos: {$totalSubelementos}");

        return Command::SUCCESS;
    }

    private function getDescricaoElemento(string $codigo): string
    {
        $descricoes = [
            '3.3.90.30' => 'Material de Consumo',
            '3.3.90.39' => 'Outros Serviços de Terceiros - Pessoa Jurídica',
            '3.3.90.33' => 'Passagens e Despesas com Locomoção',
            '3.3.90.36' => 'Outros Serviços de Terceiros - Pessoa Física',
            '3.3.90.14' => 'Diárias - Civil',
            '3.3.90.46' => 'Auxílio-Alimentação',
            '4.4.90.52' => 'Equipamentos e Material Permanente',
        ];

        return $descricoes[$codigo] ?? "Elemento {$codigo}";
    }
}
