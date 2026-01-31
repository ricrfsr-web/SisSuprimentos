<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Análise de Preços - DOD #{{ $dod->id }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0;
            color: #1f2937;
        }
        .header p {
            margin: 5px 0 0;
            color: #6b7280;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            color: #111827;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .summary-box {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }
        tr.winner td {
            background-color: #ecfdf5; /* Green 50 */
            color: #064e3b; /* Green 900 */
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: bold;
            background-color: #d1fae5;
            color: #065f46;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Análise Comparativa de Preços</h1>
        <p>Documento de Oficialização da Demanda (DOD) #{{ $dod->id }}</p>
    </div>

    <div class="summary-box">
        <table style="border: none; margin: 0;">
            <tr style="border: none;">
                <td style="border: none; width: 33%;">
                    <strong>Custo Estimado Mínimo:</strong><br>
                    <span style="color: #059669; font-size: 14px; font-weight: bold;">R$ {{ number_format($analise['custo_minimo'], 2, ',', '.') }}</span>
                </td>
                <td style="border: none; width: 33%; text-align: center;">
                    <strong>Custo Estimado Máximo:</strong><br>
                    <span style="color: #dc2626; font-size: 14px; font-weight: bold;">R$ {{ number_format($analise['custo_maximo'], 2, ',', '.') }}</span>
                </td>
                <td style="border: none; width: 33%; text-align: right;">
                    <strong>Custo Estimado Limite:</strong><br>
                    <span style="color: {{ $analise['custo_minimo'] > $analise['custo_limite'] ? '#dc2626' : '#2563eb' }}; font-size: 14px; font-weight: bold;">
                        R$ {{ number_format($analise['custo_limite'], 2, ',', '.') }}
                    </span>
                </td>
            </tr>
            <tr style="border: none;">
                <td colspan="3" style="border: none; padding-top: 10px; font-size: 10px; color: #6b7280; text-align: center; border-top: 1px dashed #e5e7eb;">
                    Total de Itens: {{ $dod->items->count() }} | Fornecedores Cotados: {{ count($analise['fornecedores']) }}
                </td>
            </tr>
        </table>
    </div>

    @foreach($dod->items as $item)
        <div class="item-block" style="page-break-inside: avoid;">
            <h3 class="section-title">Item {{ $item->numero_item ?? $loop->iteration }}: {{ $item->descricao }}</h3>
            <div style="margin-bottom: 10px; font-size: 11px;">
                <span style="margin-right: 15px;"><strong>Qtd:</strong> {{ $item->quantidade }}</span>
                <span><strong>Classificação:</strong> {{ $item->codigo_contabil }}</span>
            </div>

            @if($item->pesquisaPrecos->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Fornecedor</th>
                            <th>CNPJ</th>
                            <th class="text-right">Preço Unit.</th>
                            <th class="text-right">Total</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($item->pesquisaPrecos->sortBy('preco_unitario') as $preco)
                            @php
                                $isWinner = $preco->preco_unitario == $item->menor_preco;
                                $isSelected = $item->pesquisa_preco_selecionada_id == $preco->id;
                            @endphp
                            <tr class="{{ $isSelected ? 'winner' : ($isWinner ? 'bg-gray-50' : '') }}" style="{{ $isSelected ? 'background-color: #f0fdf4;' : '' }}">
                                <td>{{ $preco->nome_fornecedor }}</td>
                                <td>{{ $preco->cnpj_formatado }}</td>
                                <td class="text-right">R$ {{ number_format($preco->preco_unitario, 2, ',', '.') }}</td>
                                <td class="text-right">R$ {{ number_format($preco->preco_unitario * $item->quantidade, 2, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($isSelected)
                                        <span class="badge" style="background-color: #166534; color: #fff;">ESCOLHIDO</span>
                                    @elseif($isWinner)
                                        <span class="badge" style="background-color: #dcfce7; color: #166534;">MENOR PREÇO</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="color: #ef4444; font-style: italic;">Nenhuma pesquisa de preço registrada para este item.</p>
            @endif
        </div>
    @endforeach

    <div class="footer">
        Gerado automaticamente pelo SisSuprimentos em {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>
