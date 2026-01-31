{{-- Análise de Conformidade --}}
<div class="bg-yellow-50 dark:bg-yellow-900 border-l-4 border-yellow-400 p-4 mb-6">
    <h4 class="text-lg font-bold text-yellow-800 dark:text-yellow-200 mb-2">Análise de Conformidade</h4>
    <p class="text-sm text-gray-700 dark:text-gray-100 mb-2">
        Aqui será exibida a análise de conformidade referente à prestação de contas deste suprimento.
    </p>
    {{-- Exemplo de exibição de dados, ajuste conforme necessário --}}
    @if(isset($suprimento->conformidadeChecklist))
        <ul class="list-disc ml-6 text-sm text-gray-800 dark:text-gray-200">
            <li>DODs Conferidos: <strong>{{ $suprimento->conformidadeChecklist->dods_conferidos ? 'Sim' : 'Não' }}</strong></li>
            <li>Notas Fiscais Conferidas: <strong>{{ $suprimento->conformidadeChecklist->notas_fiscais_conferidas ? 'Sim' : 'Não' }}</strong></li>
            <li>Valores Conferidos: <strong>{{ $suprimento->conformidadeChecklist->valores_conferidos ? 'Sim' : 'Não' }}</strong></li>
            <li>Prazos Conferidos: <strong>{{ $suprimento->conformidadeChecklist->prazos_conferidos ? 'Sim' : 'Não' }}</strong></li>
            <li>Documentação Completa: <strong>{{ $suprimento->conformidadeChecklist->documentacao_completa ? 'Sim' : 'Não' }}</strong></li>
            <li>Classificação Correta: <strong>{{ $suprimento->conformidadeChecklist->classificacao_correta ? 'Sim' : 'Não' }}</strong></li>
            <li>Observações Internas: <span>{{ $suprimento->conformidadeChecklist->observacoes_internas }}</span></li>
        </ul>
    @else
        <span class="text-gray-500 dark:text-gray-400">Nenhuma análise registrada.</span>
    @endif
</div>
