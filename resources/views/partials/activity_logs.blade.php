@php
    /**
     * $logs variable expected
     */
@endphp
@if(isset($logs) && $logs->isNotEmpty())
    <ul class="border border-gray-200 dark:border-gray-700 rounded-md divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
        @foreach($logs as $log)
            <li class="px-4 py-4 sm:px-6">
                <div class="flex items-center justify-between flex-wrap sm:flex-nowrap">
                    <div class="flex-1 min-w-0 mb-2 sm:mb-0 mr-4">
                        <strong class="text-gray-900 dark:text-gray-100 text-sm">{{ ucfirst(str_replace('_',' ', $log->action)) }}</strong>
                        <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            @php
                                $isJson = false;
                                $payload = null;
                                if (!empty($log->details)) {
                                    $decoded = json_decode($log->details, true);
                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                        $isJson = true;
                                        $payload = $decoded;
                                    }
                                }
                                
                                // Função auxiliar para formatar valores
                                $formatValueFn = function($key, $value) {
                                    if (is_null($value) || $value === '') return '—';
                                    
                                    // Valores monetários
                                    if (in_array($key, ['valor_unitario_estimado', 'valor_unitario', 'valor_total', 'valor_real', 'valor'])) {
                                        if (is_numeric($value)) {
                                            return 'R$ ' . number_format((float)$value, 2, ',', '.');
                                        }
                                    }
                                    
                                    // Classificação contábil - usar método do modelo
                                    if ($key === 'codigo_contabil') {
                                        return \App\Models\NaturezaDespesa::formatarCodigo($value);
                                    }
                                    
                                    return $value;
                                };
                                
                                // Tradução de nomes de campos
                                $translateFieldFn = function($key) {
                                    $translations = [
                                        'descricao' => 'Descrição',
                                        'quantidade' => 'Quantidade',
                                        'valor_unitario_estimado' => 'Valor Unitário Estimado',
                                        'valor_unitario' => 'Valor Unitário',
                                        'codigo_contabil' => 'Classificação Contábil',
                                        'subelemento' => 'Subelemento',
                                        'subelemento_descricao' => 'Descrição Subelemento',
                                        'valor_total' => 'Valor Limite',
                                        'valor_real' => 'Valor Real',
                                        'numero_empenho' => 'Nº Empenho',
                                        'data_emissao' => 'Data Emissão',
                                    ];
                                    return $translations[$key] ?? ucfirst(str_replace('_', ' ', $key));
                                };
                            @endphp

                            @if($isJson && ($log->action == 'dod_item_editado' || isset($payload['before']) || isset($payload['after'])))
                                <div class="mb-2">
                                    <small class="text-gray-500 dark:text-gray-400">Alterações detalhadas:</small>
                                    <div class="overflow-x-auto mt-2 border border-gray-200 dark:border-gray-600 rounded">
                                        <table class="min-w-full text-xs text-left text-gray-500 dark:text-gray-400">
                                            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 uppercase">
                                                <tr>
                                                    <th class="px-3 py-2 border-b dark:border-gray-600">Campo</th>
                                                    <th class="px-3 py-2 border-b dark:border-gray-600">Antes</th>
                                                    <th class="px-3 py-2 border-b dark:border-gray-600">Depois</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                            @php
                                                $before = $payload['before'] ?? [];
                                                $after = $payload['after'] ?? [];
                                                $keys = array_unique(array_merge(array_keys($before), array_keys($after)));
                                            @endphp
                                            @foreach($keys as $k)
                                                @php
                                                    $beforeVal = $before[$k] ?? null;
                                                    $afterVal = $after[$k] ?? null;
                                                    $hasChanged = $beforeVal != $afterVal;
                                                @endphp
                                                @if($hasChanged)
                                                <tr>
                                                    <td class="px-3 py-2 font-medium text-gray-900 dark:text-gray-100 break-words max-w-xs">{{ $translateFieldFn($k) }}</td>
                                                    <td class="px-3 py-2 text-gray-500 dark:text-gray-400 break-words max-w-xs">{{ $formatValueFn($k, $beforeVal) }}</td>
                                                    <td class="px-3 py-2 text-green-600 dark:text-green-400 font-bold break-words max-w-xs">{{ $formatValueFn($k, $afterVal) }}</td>
                                                </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                            @elseif($isJson)
                                <div class="mb-2">
                                    @if(is_array($payload) && !empty($payload))
                                        @php
                                            // Detectar se é uma lista de classificações e valores
                                            $isClassificacaoValor = true;
                                            foreach($payload as $k => $v) {
                                                // Se a chave parece ser uma classificação contábil (6 dígitos) e valor é numérico
                                                if ((!is_string($k) || strlen($k) != 6 || !ctype_digit($k)) && !is_numeric($v)) {
                                                    $isClassificacaoValor = false;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        
                                        @if($isClassificacaoValor)
                                            @foreach($payload as $classificacao => $valor)
                                                <div class="text-xs">
                                                    {{ \App\Models\NaturezaDespesa::formatarCodigo($classificacao) }}: 
                                                    R$ {{ number_format((float)$valor, 2, ',', '.') }}
                                                </div>
                                            @endforeach
                                        @else
                                            @foreach($payload as $k => $v)
                                                <div class="text-xs">{{ ucfirst(str_replace('_', ' ', $k)) }}: {{ is_array($v) ? json_encode($v) : $v }}</div>
                                            @endforeach
                                        @endif
                                    @endif
                                </div>
                            @else
                                <div class="text-xs mb-0">{{ $log->details }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="text-right text-xs text-gray-400 flex-shrink-0">
                        @if($log->user)
                            {{ optional($log->user)->name ?? 'Sistema' }} — {{ $log->setor ?? optional($log->user)->lotacao ?? '' }}
                        @else
                            Sistema
                        @endif
                        <br>
                        {{ $log->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
@else
    <div class="p-4 text-sm text-gray-700 bg-gray-100 rounded-lg dark:bg-gray-700 dark:text-gray-300" role="alert">
        Nenhuma atividade registrada.
    </div>
@endif
