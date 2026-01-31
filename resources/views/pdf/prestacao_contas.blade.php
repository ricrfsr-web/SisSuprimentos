<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Prestação de Contas - Suprimento #{{ $suprimento->id }}</title>
    <style>
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            font-size: 9px; 
            line-height: 1.3;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 15px;
            page-break-inside: auto;
        }
        tr { page-break-inside: avoid; page-break-after: auto; }
        th, td { 
            border: 1px solid #333; 
            padding: 4px; 
            text-align: left; 
            vertical-align: top;
        }
        th { 
            background-color: #e0e0e0; 
            font-weight: bold;
            text-align: center;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .section-title {
            background-color: #333;
            color: white;
            padding: 6px;
            margin-top: 20px;
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 10px;
        }
        .subsection-title {
            background-color: #666;
            color: white;
            padding: 5px;
            margin-top: 15px;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 9px;
        }
        .total { 
            font-weight: bold; 
            text-align: right; 
            background-color: #f5f5f5;
        }
        .info-box {
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            padding: 8px;
            margin-bottom: 15px;
        }
        .page-break {
            page-break-before: always;
        }
        .dod-detail {
            margin-top: 20px;
            border: 2px solid #333;
            padding: 10px;
            page-break-inside: avoid;
        }
        .small-text {
            font-size: 8px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h3 style="margin: 5px 0;">MINISTÉRIO DA EDUCAÇÃO</h3>
        <h4 style="margin: 5px 0;">UNIVERSIDADE FEDERAL DA INTEGRAÇÃO LATINO-AMERICANA</h4>
        <h3 style="margin: 10px 0;">PRESTAÇÃO DE CONTAS DE SUPRIMENTO DE FUNDOS</h3>
        <p style="margin: 5px 0;"><strong>Processo:</strong> {{ $suprimento->processo_mae ?? 'N/A' }}</p>
    </div>

    {{-- SEÇÃO 1: DADOS DO SUPRIDO --}}
    <div class="section-title">1. IDENTIFICAÇÃO DO SUPRIDO</div>
    <table>
        <tbody>
            <tr>
                <td style="width: 25%;"><strong>Nome:</strong></td>
                <td style="width: 75%;">{{ $user->name }}</td>
            </tr>
            <tr>
                <td><strong>CPF:</strong></td>
                <td>{{ $user->cpf ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td><strong>E-mail:</strong></td>
                <td>{{ $user->email }}</td>
            </tr>
            <tr>
                <td><strong>Lotação:</strong></td>
                <td>{{ $user->lotacao ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td><strong>Cargo:</strong></td>
                <td>{{ $user->cargo ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td><strong>Telefone:</strong></td>
                <td>{{ $user->telefone ?? 'Não informado' }}</td>
            </tr>
        </tbody>
    </table>

    {{-- SEÇÃO 2: DADOS DO SUPRIMENTO --}}
    <div class="section-title">2. DADOS DO SUPRIMENTO DE FUNDOS</div>
    <table>
        <tbody>
            <tr>
                <td style="width: 25%;"><strong>Suprimento ID:</strong></td>
                <td style="width: 75%;">{{ $suprimento->id }}</td>
            </tr>
            <tr>
                <td><strong>Processo SEI:</strong></td>
                <td>{{ $suprimento->processo_mae ?? 'Não informado' }}</td>
            </tr>
            <tr>
                <td><strong>Data de Início:</strong></td>
                <td>{{ \Carbon\Carbon::parse($suprimento->data_inicio)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td><strong>Data de Término:</strong></td>
                <td>{{ \Carbon\Carbon::parse($suprimento->data_fim)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td><strong>{{ strtoupper($suprimento->status) }}</strong></td>
            </tr>
            <tr>
                <td><strong>Valor Total Concedido:</strong></td>
                <td><strong>R$ {{ number_format($suprimento->valor_total, 2, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- HISTÓRICO DO SUPRIMENTO --}}
    <div class="subsection-title">2.1. Histórico de Movimentações do Suprimento</div>
    @if(isset($suprimentoLogs) && $suprimentoLogs->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th style="width: 12%;">Data/Hora</th>
                    <th style="width: 20%;">Usuário</th>
                    <th style="width: 18%;">Ação</th>
                    <th style="width: 50%;">Detalhes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suprimentoLogs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->user?->name ?? 'Sistema' }}<br><span class="small-text">{{ $log->setor ?? '' }}</span></td>
                    <td>{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                    <td class="small-text">
                        @php
                            $decoded = @json_decode($log->details, true);
                        @endphp
                        @if($decoded && json_last_error() === JSON_ERROR_NONE)
                            <pre style="margin:0; white-space: pre-wrap; font-size: 7px;">{{ json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        @else
                            {{ $log->details }}
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="info-box">Nenhum histórico registrado para este suprimento.</p>
    @endif

    {{-- SEÇÃO 3: RESUMO ORÇAMENTÁRIO --}}
    <div class="section-title">3. RESUMO ORÇAMENTÁRIO POR NATUREZA DE DESPESA</div>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Natureza</th>
                <th style="width: 35%;">Descrição</th>
                <th style="width: 15%;">Limite Concedido</th>
                <th style="width: 15%;">Bloqueado</th>
                <th style="width: 15%;">Executado</th>
                <th style="width: 15%;">Disponível</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalLimite = 0;
                $totalBloqueado = 0;
                $totalExecutado = 0;
                $totalDisponivel = 0;
            @endphp
            @foreach($suprimento->saldos as $saldo)
                @php
                    $disponivel = $saldo->valor_total - $saldo->valor_bloqueado - $saldo->valor_executado;
                    $totalLimite += $saldo->valor_total;
                    $totalBloqueado += $saldo->valor_bloqueado;
                    $totalExecutado += $saldo->valor_executado;
                    $totalDisponivel += $disponivel;
                    
                    // Busca descrição da natureza a partir das classificações ativas
                    $elemento = \App\Models\ClassificacaoOrcamentaria::extrairElemento($saldo->natureza_despesa ?? '');
                    $descricao = $classificacoesMap[$elemento]->descricao ?? 'Outras Despesas';
                    $codigoFormatado = \App\Models\ClassificacaoOrcamentaria::formatarCodigo($saldo->natureza_despesa);
                @endphp
            <tr>
                <td style="text-align: center;">{{ $codigoFormatado }}</td>
                <td>{{ $descricao }}</td>
                <td style="text-align: right;">R$ {{ number_format($saldo->valor_total, 2, ',', '.') }}</td>
                <td style="text-align: right;">R$ {{ number_format($saldo->valor_bloqueado, 2, ',', '.') }}</td>
                <td style="text-align: right;">R$ {{ number_format($saldo->valor_executado, 2, ',', '.') }}</td>
                <td style="text-align: right;">R$ {{ number_format($disponivel, 2, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="2" style="text-align: right;"><strong>TOTAIS:</strong></td>
                <td style="text-align: right;"><strong>R$ {{ number_format($totalLimite, 2, ',', '.') }}</strong></td>
                <td style="text-align: right;"><strong>R$ {{ number_format($totalBloqueado, 2, ',', '.') }}</strong></td>
                <td style="text-align: right;"><strong>R$ {{ number_format($totalExecutado, 2, ',', '.') }}</strong></td>
                <td style="text-align: right;"><strong>R$ {{ number_format($totalDisponivel, 2, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- SEÇÃO 4: RESUMO DOS DODs --}}
    <div class="section-title">4. RESUMO DOS DOCUMENTOS DE OFICIALIZAÇÃO DE DEMANDA (DODs)</div>
    <table>
        <thead>
            <tr>
                <th style="width: 8%;">DOD #</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 30%;">Objeto</th>
                <th style="width: 12%;">Qtd. Itens</th>
                <th style="width: 15%;">Valor Estimado</th>
                <th style="width: 15%;">Valor Executado</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalEstimado = 0;
                $totalExecutadoGeral = 0;
            @endphp
            @foreach($suprimento->dods as $dod)
                @php
                    $valorEstimado = $dod->items->sum(function($item) {
                        return $item->quantidade * $item->valor_unitario_estimado;
                    });
                    $valorExecutado = $dod->items->sum(function($item) {
                        return $item->compras->sum('valor_real');
                    });
                    $totalEstimado += $valorEstimado;
                    $totalExecutadoGeral += $valorExecutado;
                @endphp
            <tr>
                <td style="text-align: center;"><strong>#{{ $dod->id }}</strong></td>
                <td style="text-align: center;">{{ $dod->status }}</td>
                <td>{{ $dod->objeto }}</td>
                <td style="text-align: center;">{{ $dod->items->count() }}</td>
                <td style="text-align: right;">R$ {{ number_format($valorEstimado, 2, ',', '.') }}</td>
                <td style="text-align: right;">R$ {{ number_format($valorExecutado, 2, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="4" style="text-align: right;"><strong>TOTAIS:</strong></td>
                <td style="text-align: right;"><strong>R$ {{ number_format($totalEstimado, 2, ',', '.') }}</strong></td>
                <td style="text-align: right;"><strong>R$ {{ number_format($totalExecutadoGeral, 2, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- SEÇÃO 5: DETALHAMENTO DAS COMPRAS (NOTAS FISCAIS) --}}
    <div class="section-title">5. DETALHAMENTO DAS DESPESAS EXECUTADAS (NOTAS FISCAIS)</div>
    @php $totalGeralNF = 0; @endphp
    @if($suprimento->dods->flatMap->items->flatMap->compras->count() > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Data Compra</th>
                <th style="width: 25%;">Fornecedor</th>
                <th style="width: 10%;">NF Nº</th>
                <th style="width: 8%;">DOD #</th>
                <th style="width: 32%;">Item / Descrição</th>
                <th style="width: 15%;">Valor (R$)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suprimento->dods as $dod)
                @foreach($dod->items as $item)
                    @foreach($item->compras as $compra)
                    <tr>
                        <td style="text-align: center;">{{ \Carbon\Carbon::parse($compra->data_compra)->format('d/m/Y') }}</td>
                        <td>{{ $compra->fornecedor_nome }}<br><span class="small-text">{{ $compra->fornecedor_cnpj }}</span></td>
                        <td style="text-align: center;">{{ $compra->nf_numero }}</td>
                        <td style="text-align: center;"><strong>#{{ $dod->id }}</strong></td>
                        <td>{{ $item->descricao }}</td>
                        <td style="text-align: right;"><strong>R$ {{ number_format($compra->valor_real, 2, ',', '.') }}</strong></td>
                    </tr>
                    @php $totalGeralNF += $compra->valor_real; @endphp
                    @endforeach
                @endforeach
            @endforeach
            <tr class="total">
                <td colspan="5" style="text-align: right;"><strong>TOTAL GERAL EXECUTADO:</strong></td>
                <td style="text-align: right;"><strong>R$ {{ number_format($totalGeralNF, 2, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
    @else
    <p class="info-box">Nenhuma compra foi registrada até o momento.</p>
    @endif

    {{-- QUEBRA DE PÁGINA --}}
    <div class="page-break"></div>

    {{-- SEÇÃO 6: DETALHAMENTO COMPLETO DOS DODs --}}
    <div class="section-title">6. DETALHAMENTO COMPLETO DOS DODs</div>
    <p class="small-text" style="margin-bottom: 10px;">Esta seção apresenta todos os DODs vinculados ao suprimento com informações completas, incluindo itens, compras realizadas, retornos e histórico de movimentações.</p>
    
    @foreach($suprimento->dods as $index => $dod)
        <div class="dod-detail">
            <div class="subsection-title">DOD #{{ $dod->id }} — {{ strtoupper($dod->status) }}</div>
            
            {{-- Informações Básicas do DOD --}}
            <table style="margin-bottom: 10px;">
                <tbody>
                    <tr>
                        <td style="width: 20%;"><strong>DOD ID:</strong></td>
                        <td style="width: 30%;">{{ $dod->id }}</td>
                        <td style="width: 20%;"><strong>Status Atual:</strong></td>
                        <td style="width: 30%;"><strong>{{ strtoupper($dod->status) }}</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Demandante:</strong></td>
                        <td colspan="3">{{ $dod->user->name ?? 'N/A' }} ({{ $dod->user->email ?? '' }})</td>
                    </tr>
                    <tr>
                        <td><strong>Criado em:</strong></td>
                        <td>{{ $dod->created_at->format('d/m/Y H:i') }}</td>
                        <td><strong>Atualizado em:</strong></td>
                        <td>{{ $dod->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Objeto:</strong></td>
                        <td colspan="3">{{ $dod->objeto }}</td>
                    </tr>
                    <tr>
                        <td><strong>Justificativa:</strong></td>
                        <td colspan="3">{{ $dod->justificativa }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Itens do DOD --}}
            <div style="background-color: #f0f0f0; padding: 3px; margin-bottom: 5px;"><strong>Itens do DOD:</strong></div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 8%;">Item</th>
                        <th style="width: 37%;">Descrição</th>
                        <th style="width: 10%;">Classif.</th>
                        <th style="width: 8%;">Qtd</th>
                        <th style="width: 12%;">Vlr Unit. Est.</th>
                        <th style="width: 12%;">Subtotal Est.</th>
                        <th style="width: 13%;">Vlr Real Pago</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $subtotalEstimado = 0;
                        $subtotalReal = 0;
                    @endphp
                    @foreach($dod->items as $itemIndex => $item)
                        @php
                            $subEst = $item->quantidade * $item->valor_unitario_estimado;
                            $subReal = $item->compras->sum('valor_real');
                            $subtotalEstimado += $subEst;
                            $subtotalReal += $subReal;
                            
                            // Formatar classificação contábil com subelemento
                            $classif = \App\Models\ClassificacaoOrcamentaria::formatarCodigo($item->codigo_contabil ?? 'N/A');
                            if ($item->subelemento) {
                                $classif .= '.' . $item->subelemento;
                            }
                        @endphp
                    <tr>
                        <td style="text-align: center;">{{ $itemIndex + 1 }}</td>
                        <td>{{ $item->descricao }}</td>
                        <td style="text-align: center; font-size: 7px;">
                            {{ $classif }}
                            @if($item->subelemento && $item->subelemento_descricao)
                                <br><span style="font-size: 6px; color: #666;">{{ Str::limit($item->subelemento_descricao, 25) }}</span>
                            @endif
                        </td>
                        <td style="text-align: center;">{{ $item->quantidade }}</td>
                        <td style="text-align: right;">R$ {{ number_format($item->valor_unitario_estimado, 2, ',', '.') }}</td>
                        <td style="text-align: right;">R$ {{ number_format($subEst, 2, ',', '.') }}</td>
                        <td style="text-align: right;">
                            @if($item->compra)
                                <strong>R$ {{ number_format($subReal, 2, ',', '.') }}</strong>
                            @else
                                <span class="small-text">—</span>
                            @endif
                        </td>
                    </tr>
                    @if($item->compra)
                    <tr>
                        <td colspan="7" style="background-color: #f9f9f9; font-size: 8px;">
                            <strong>NF:</strong> {{ $item->compra->nf_numero }} | 
                            <strong>Fornecedor:</strong> {{ $item->compra->fornecedor_nome }} ({{ $item->compra->fornecedor_cnpj }}) | 
                            <strong>Data:</strong> {{ \Carbon\Carbon::parse($item->compra->data_compra)->format('d/m/Y') }}
                        </td>
                    </tr>
                    @endif
                    @endforeach
                    <tr class="total">
                        <td colspan="5" style="text-align: right;"><strong>SUBTOTAIS:</strong></td>
                        <td style="text-align: right;"><strong>R$ {{ number_format($subtotalEstimado, 2, ',', '.') }}</strong></td>
                        <td style="text-align: right;"><strong>R$ {{ number_format($subtotalReal, 2, ',', '.') }}</strong></td>
                    </tr>
                </tbody>
            </table>
            {{-- Retornos do DOD (se houver) --}}
            @php $returnsForDod = $dodReturns[$dod->id] ?? collect(); @endphp
            @if($returnsForDod->isNotEmpty())
            <div style="background-color: #fff3cd; padding: 3px; margin-top: 8px; margin-bottom: 5px;"><strong>Retornos/Observações:</strong></div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Data</th>
                        <th style="width: 20%;">Usuário</th>
                        <th style="width: 18%;">Fluxo</th>
                        <th style="width: 50%;">Observação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($returnsForDod as $r)
                    <tr>
                        <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $r->user?->name ?? 'Sistema' }}</td>
                        <td style="font-size: 8px;">{{ $r->from_role }} → {{ $r->to_role }}</td>
                        <td class="small-text">{{ $r->observacao }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif

            {{-- Histórico Completo do DOD --}}
            @php $logsForDod = $dodLogs[$dod->id] ?? collect(); @endphp
            @if($logsForDod->isNotEmpty())
            <div style="background-color: #e7f3ff; padding: 3px; margin-top: 8px; margin-bottom: 5px;"><strong>Histórico de Movimentações:</strong></div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Data/Hora</th>
                        <th style="width: 20%;">Usuário</th>
                        <th style="width: 18%;">Ação</th>
                        <th style="width: 50%;">Detalhes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logsForDod as $log)
                        @php 
                            $decoded = @json_decode($log->details, true);
                            
                            // Função para formatar valores no histórico
                            $formatHistoryValue = function($key, $value) {
                                if (is_null($value) || $value === '') return '—';
                                
                                // Valores monetários
                                if (in_array($key, ['valor_unitario_estimado', 'valor_unitario', 'valor_total', 'valor_real', 'valor'])) {
                                    if (is_numeric($value)) {
                                        return 'R$ ' . number_format((float)$value, 2, ',', '.');
                                    }
                                }
                                
                                // Classificação contábil
                                if ($key === 'codigo_contabil') {
                                    return \App\Models\ClassificacaoOrcamentaria::formatarCodigo($value);
                                }
                                
                                return $value;
                            };
                        @endphp
                    <tr>
                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $log->user?->name ?? 'Sistema' }}<br><span class="small-text">{{ $log->setor ?? '' }}</span></td>
                        <td style="font-size: 8px;">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                        <td style="font-size: 7px;">
                            @if($decoded && json_last_error() === JSON_ERROR_NONE)
                                @if(isset($decoded['before']) && isset($decoded['after']))
                                    {{-- Mostra alterações de forma estruturada --}}
                                    <table style="width: 100%; border: none; margin: 0;">
                                        @foreach($decoded['before'] as $key => $beforeVal)
                                            @php
                                                $afterVal = $decoded['after'][$key] ?? null;
                                                if($beforeVal != $afterVal) {
                                                    $translations = [
                                                        'descricao' => 'Descrição',
                                                        'quantidade' => 'Qtd',
                                                        'valor_unitario_estimado' => 'Vlr Unit',
                                                        'codigo_contabil' => 'Classif.',
                                                    ];
                                                    $label = $translations[$key] ?? $key;
                                                    echo '<tr style="border: none;">
                                                        <td style="border: none; padding: 1px; width: 25%;"><strong>'.$label.':</strong></td>
                                                        <td style="border: none; padding: 1px; color: #999;">'.$formatHistoryValue($key, $beforeVal).'</td>
                                                        <td style="border: none; padding: 1px; width: 5%;">→</td>
                                                        <td style="border: none; padding: 1px;"><strong>'.$formatHistoryValue($key, $afterVal).'</strong></td>
                                                    </tr>';
                                                }
                                            @endphp
                                        @endforeach
                                    </table>
                                @else
                                    <pre style="margin:0; white-space: pre-wrap; font-size: 6px;">{{ json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                @endif
                            @else
                                {{ $log->details }}
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="small-text" style="margin-top: 5px;">Sem histórico registrado para este DOD.</p>
            @endif
        </div>
        
        @if($index < count($suprimento->dods) - 1)
        <div style="margin: 15px 0; border-bottom: 2px dashed #999;"></div>
        @endif
    @endforeach

    {{-- SEÇÃO FINAL: ASSINATURAS --}}
    <div class="page-break"></div>
    <div class="section-title">7. DECLARAÇÃO E ASSINATURAS</div>
    
    <div class="info-box" style="margin-top: 20px; padding: 15px;">
        <p style="text-align: justify; margin-bottom: 15px;">
            Declaro, para os devidos fins, que os recursos do Suprimento de Fundos concedidos foram aplicados 
            de acordo com as normas vigentes, que as despesas realizadas estão devidamente comprovadas através 
            das notas fiscais anexadas, e que os saldos não utilizados serão devolvidos ao Tesouro Nacional 
            conforme legislação aplicável.
        </p>
        
        <div style="margin-top: 50px;">
            <table style="border: none;">
                <tr style="border: none;">
                    <td style="border: none; text-align: center; width: 50%; padding-top: 40px;">
                        _____________________________________________<br>
                        <strong>{{ $user->name }}</strong><br>
                        <span class="small-text">Suprido - {{ $user->cpf ?? 'CPF não informado' }}</span><br>
                        <span class="small-text">Data: {{ now()->format('d/m/Y') }}</span>
                    </td>
                    <td style="border: none; width: 50%;"></td>
                </tr>
            </table>
        </div>
    </div>

    <div style="margin-top: 30px; text-align: center; font-size: 7px; color: #666;">
        <hr style="border-top: 1px solid #ccc;">
        Documento gerado automaticamente pelo Sistema de Gestão de Suprimentos - UNILA<br>
        Data de Geração: {{ now()->format('d/m/Y H:i:s') }}<br>
        Prestação de Contas #{{ $prestacao->id ?? 'N/A' }} - Suprimento #{{ $suprimento->id }}
    </div>
</body>
</html>