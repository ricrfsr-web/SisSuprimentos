@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 border-t-4 border-yellow-500 shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-yellow-50 dark:bg-yellow-900/20 border-b border-yellow-100 dark:border-yellow-800">
            <h5 class="text-lg font-bold text-yellow-800 dark:text-yellow-100">Aprovação de Despesa (Ordenador) - DOD #{{ $dod->id }}</h5>
        </div>
        <div class="p-6">
            
            <div class="flex flex-col md:flex-row justify-between mb-6 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg border border-gray-100 dark:border-gray-600">
                <div class="mb-4 md:mb-0 space-y-2">
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        <span class="font-bold text-gray-900 dark:text-gray-100">Demandante:</span> {{ $dod->user->name }}
                    </p>
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        <span class="font-bold text-gray-900 dark:text-gray-100">Suprido Executor:</span>
                        @if($dod->suprimento)
                            <a href="{{ route('suprimentos.saldos', $dod->suprimento) }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 underline">{{ $dod->suprimento->user->name }}</a>
                        @else
                            {{ $dod->suprimento->user->name ?? 'Não definido' }}
                        @endif
                    </p>
                </div>
                <div class="md:text-right">
                    <p class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">Valor Total</p>
                    <h4 class="text-3xl font-bold text-blue-600 dark:text-blue-400">R$ {{ number_format($dod->items->sum(fn($i) => $i->quantidade * $i->valor_unitario_estimado), 2, ',', '.') }}</h4>
                </div>
            </div>

            <div class="overflow-x-auto border border-gray-200 dark:border-gray-600 rounded-lg mb-8">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Item</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Classificação</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider">Valor Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                        @foreach($dod->items as $item)
                        @php
                            $classif = $item->codigo_contabil ? \App\Models\NaturezaDespesa::formatarCodigo($item->codigo_contabil) : 'Não classificado';
                            if ($item->subelemento) {
                                $classif .= '.' . $item->subelemento;
                            }
                        @endphp
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                {{ $item->descricao }}
                                @if($item->subelemento && $item->subelemento_descricao)
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $item->subelemento_descricao }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    {{ $classif }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold text-gray-900 dark:text-gray-100">
                                R$ {{ number_format($item->quantidade * $item->valor_unitario_estimado, 2, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <form action="{{ route('dods.storeOrdenador', $dod) }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-red-600 dark:text-red-400 mb-2">Motivo (Obrigatório apenas se Rejeitar)</label>
                    <textarea name="motivo_rejeicao" class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" rows="3" placeholder="Informe o motivo da rejeição..."></textarea>
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" name="acao" value="rejeitar" class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 border border-red-300 dark:border-red-700 shadow-sm text-sm font-medium rounded-md text-red-700 dark:text-red-400 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Rejeitar e Estornar Saldo
                    </button>
                    <button type="submit" name="acao" value="aprovar" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
                        <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        Aprovar Despesa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
