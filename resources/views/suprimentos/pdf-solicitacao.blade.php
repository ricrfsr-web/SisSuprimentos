<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Solicitação de Suprimento de Fundos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .header h2 {
            font-size: 12pt;
            font-weight: normal;
        }
        .section {
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #e0e0e0;
            padding: 5px 8px;
            font-weight: bold;
            font-size: 11pt;
            margin-bottom: 8px;
            border-left: 4px solid #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table td {
            padding: 6px;
            border: 1px solid #666;
            vertical-align: top;
        }
        .label {
            font-weight: bold;
            width: 25%;
            background-color: #f5f5f5;
        }
        .value {
            width: 75%;
        }
        .text-content {
            text-align: justify;
            padding: 10px;
            background-color: #fafafa;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }
        .text-content p {
            margin-bottom: 8px;
        }
        .checkbox {
            display: inline-block;
            width: 15px;
            height: 15px;
            border: 2px solid #000;
            margin-right: 5px;
            vertical-align: middle;
        }
        .checkbox.checked::before {
            content: 'X';
            display: block;
            text-align: center;
            font-weight: bold;
            line-height: 15px;
        }
        .signature-block {
            margin-top: 40px;
            page-break-inside: avoid;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 60%;
            margin: 40px auto 5px;
            text-align: center;
        }
        .signature-info {
            text-align: center;
            font-size: 10pt;
        }
        .footer {
            margin-top: 30px;
            font-size: 9pt;
            text-align: center;
            color: #666;
        }
        .natureza-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        .natureza-table th, .natureza-table td {
            border: 1px solid #666;
            padding: 6px;
            text-align: left;
        }
        .natureza-table th {
            background-color: #e0e0e0;
            font-weight: bold;
        }
        .natureza-table td.valor {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>UNIVERSIDADE FEDERAL DA INTEGRAÇÃO LATINO-AMERICANA</h1>
        <h2>
            FORMULÁRIO DE SOLICITAÇÃO DE SUPRIMENTO DE FUNDOS
            @if(($suprimento->versao_solicitacao ?? 1) > 1)
                CORRIGIDO
            @endif
        </h2>
        @if(isset($suprimento->versao_solicitacao) && $suprimento->versao_solicitacao > 0)
            <p style="font-size: 10pt; margin-top: 5px; color: #333;">
                <strong>Versão {{ $suprimento->versao_solicitacao }}</strong>
            </p>
        @endif
    </div>

    <!-- Seção Proponente -->
    <div class="section">
        <div class="section-title">PROPONENTE</div>
        <table>
            <tr>
                <td class="label">Nome:</td>
                <td class="value">{{ $suprimento->proponente_nome ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">CPF:</td>
                <td class="value">{{ $suprimento->proponente_cpf ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">SIAPE:</td>
                <td class="value">{{ $suprimento->proponente_siape ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Cargo:</td>
                <td class="value">{{ $suprimento->proponente_cargo ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Setor:</td>
                <td class="value">{{ $suprimento->proponente_setor ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Ramal:</td>
                <td class="value">{{ $suprimento->proponente_ramal ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Seção Suprido -->
    <div class="section">
        <div class="section-title">SUPRIDO</div>
        <table>
            <tr>
                <td class="label">Nome:</td>
                <td class="value">{{ $suprimento->suprido_nome ?? $suprimento->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">CPF:</td>
                <td class="value">{{ $suprimento->suprido_cpf ?? $suprimento->user->cpf ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">SIAPE:</td>
                <td class="value">{{ $suprimento->suprido_siape ?? $suprimento->user->siape ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Cargo:</td>
                <td class="value">{{ $suprimento->suprido_cargo ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Setor:</td>
                <td class="value">{{ $suprimento->suprido_setor ?? $suprimento->user->lotacao ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Ramal:</td>
                <td class="value">{{ $suprimento->suprido_ramal ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Finalidade -->
    <div class="section">
        <div class="section-title">FINALIDADE</div>
        <div class="text-content">
            <p>A presente solicitação visa atender as eventuais demandas que exijam pronto pagamento em espécie, despesas de pequeno vulto, e outras despesas urgentes em que seja inviável a realização de processo normal de contratação e despesa pública.</p>
        </div>
    </div>

    <!-- Justificativa -->
    <div class="section">
        <div class="section-title">JUSTIFICATIVA</div>
        <div class="text-content">
            <p>A utilização de suprimento de fundos é indispensável para atender as demandas imediatas que, por sua natureza, não se enquadram no processo licitatório normal.</p>
        </div>
    </div>

    <!-- Fundamento Legal -->
    <div class="section">
        <div class="section-title">FUNDAMENTO LEGAL</div>
        <div class="text-content">
            <p><strong>Decreto n.º 93872 de 23/12/1986, art. 45,</strong></p>
            <p>III - despesas de pequeno vulto, conforme limite de Portaria do Min. da Fazenda.</p>
        </div>
    </div>

    <!-- Natureza da Despesa -->
    <div class="section">
        <div class="section-title">NATUREZA DA DESPESA</div>
        @php
            $naturezasSolicitadas = collect($suprimento->solicitacao_naturezas ?? []);
        @endphp

        @if($naturezasSolicitadas->isNotEmpty())
            <table class="natureza-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Descrição</th>
                        <th>Valor (R$)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($naturezasSolicitadas as $natureza)
                    @php
                        $codigo = $natureza['codigo'] ?? '';
                        $elemento = \App\Models\ClassificacaoOrcamentaria::extrairElemento($codigo);
                        $descricao = $classificacoesMap[$elemento]->descricao ?? 'Outras Despesas';
                        $codigoFormatado = \App\Models\ClassificacaoOrcamentaria::formatarCodigo($codigo);
                    @endphp
                    <tr>
                        <td>{{ $codigoFormatado }}</td>
                        <td>{{ $descricao }}</td>
                        <td class="valor">{{ number_format($natureza['valor'] ?? 0, 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" style="text-align: right; font-weight: bold;">TOTAL:</td>
                        <td class="valor">{{ number_format($suprimento->valor_total, 2, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @elseif($suprimento->saldos && $suprimento->saldos->count() > 0)
            <table class="natureza-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Descrição</th>
                        <th>Valor (R$)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suprimento->saldos as $saldo)
                    @php
                        $elemento = \App\Models\ClassificacaoOrcamentaria::extrairElemento($saldo->natureza_despesa ?? '');
                        $descricao = $classificacoesMap[$elemento]->descricao ?? 'Outras Despesas';
                        $codigoFormatado = \App\Models\ClassificacaoOrcamentaria::formatarCodigo($saldo->natureza_despesa);
                    @endphp
                    <tr>
                        <td>{{ $codigoFormatado }}</td>
                        <td>{{ $descricao }}</td>
                        <td class="valor">{{ number_format($saldo->valor_total, 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" style="text-align: right; font-weight: bold;">TOTAL:</td>
                        <td class="valor">{{ number_format($suprimento->valor_total, 2, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @else
            <div class="text-content">
                <p><em>Naturezas de despesa a serem definidas posteriormente.</em></p>
                <p><strong>Valor Total Estimado: R$ {{ number_format($suprimento->valor_total, 2, ',', '.') }}</strong></p>
            </div>
        @endif
    </div>

    <!-- Prazos -->
    <div class="section">
        <div class="section-title">PRAZOS</div>
        <div class="text-content">
            <p><strong>(art. 9º, parágrafo único, Resolução nº 4/2024/Consun)</strong></p>
            <p style="margin-top: 10px;">
                <strong>Aplicação:</strong>
                <span class="checkbox {{ $suprimento->prazo_dias == 60 ? 'checked' : '' }}"></span> 60 dias
                &nbsp;&nbsp;&nbsp;&nbsp;
                <span class="checkbox {{ $suprimento->prazo_dias == 90 ? 'checked' : '' }}"></span> 90 dias
            </p>
            
            @if($suprimento->prazo_dias == 90 && $suprimento->justificativa_prazo)
            <p style="margin-top: 10px;"><strong>Justificativa (90 dias):</strong></p>
            <p style="margin-top: 5px; padding: 8px; background: #fff; border: 1px solid #999;">
                {{ $suprimento->justificativa_prazo }}
            </p>
            @endif
        </div>
    </div>

    <!-- Declaração -->
    <div class="section">
        <div class="section-title">DECLARAÇÃO</div>
        <div class="text-content">
            <p>O Suprido declara estar ciente da legislação aplicável à concessão de suprimento de fundos, em especial aos dispositivos que regulam sua finalidade, prazos de utilização e de prestação de contas.</p>
        </div>
    </div>

    <!-- Instruções -->
    <div class="section">
        <div class="section-title">INSTRUÇÕES PARA ABERTURA DO PROCESSO</div>
        <div class="text-content">
            <ol style="margin-left: 20px;">
                <li>Instruir processo administrativo eletrônico do tipo "suprimento de fundos (pagamento) - (052.22)"</li>
                <li>Adicionar este Formulário de Solicitação de Empenho</li>
                <li>Encaminhar o processo eletrônico à PROPLAN para análise e autorização da concessão</li>
            </ol>
        </div>
    </div>

    <div class="footer" style="margin-top: 60px;">
        <p>Documento gerado pelo Sistema de Gestão de Suprimentos - UNILA</p>
        <p>Suprimento ID: {{ $suprimento->id }} | Gerado em: {{ now()->format('d/m/Y H:i:s') }}</p>
        <p><em>Este documento deverá ser assinado eletronicamente no processo administrativo.</em></p>
    </div>
</body>
</html>
