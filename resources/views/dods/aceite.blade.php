@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ showReturnModal: false }">
    <div class="bg-white dark:bg-gray-800 border-t-4 border-green-500 shadow-md rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-green-50 dark:bg-green-900/20 border-b border-green-100 dark:border-green-800 flex justify-between items-center">
            <h5 class="text-lg font-bold text-green-800 dark:text-green-100">Aceite do Suprido - DOD #{{ $dod->id }}</h5>
        </div>
        <div class="p-6">
            
            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 mb-6 border border-gray-200 dark:border-gray-600">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">Solicitante</span>
                        <span class="block text-md font-semibold text-gray-900 dark:text-gray-100">{{ $dod->user->name }}</span>
                    </div>
                    <div>
                        <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">Justificativa</span>
                        <span class="block text-md text-gray-800 dark:text-gray-200">{{ $dod->justificativa }}</span>
                    </div>
                </div>
            </div>

            <h6 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center">
                <svg class="h-5 w-5 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Impacto na Carteira
            </h6>
            
            <div class="overflow-x-auto border border-gray-200 dark:border-gray-600 rounded-lg mb-8">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Item</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Classificação</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider">Subtotal (Bloqueio)</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                        @php $totalGeral = 0; @endphp
                        @foreach($dod->items as $item)
                        @php 
                            $subtotal = $item->quantidade * $item->valor_unitario_estimado;
                            $totalGeral += $subtotal;
                            $classif = $item->codigo_contabil ? \App\Models\NaturezaDespesa::formatarCodigo($item->codigo_contabil) : 'Não classificado';
                            if ($item->subelemento) {
                                $classif .= '.' . $item->subelemento;
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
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
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-red-600 dark:text-red-400">
                                R$ {{ number_format($subtotal, 2, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                        <tr class="bg-gray-50 dark:bg-gray-700 font-semibold">
                            <td colspan="2" class="px-6 py-4 text-right text-sm text-gray-700 dark:text-gray-300">Total a Bloquear:</td>
                            <td class="px-6 py-4 text-right text-sm text-red-600 dark:text-red-400">R$ {{ number_format($totalGeral, 2, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <form action="{{ route('dods.storeAceite', $dod) }}" method="POST">
                @csrf
                
                <div class="flex flex-col-reverse md:flex-row md:justify-between items-center gap-4 mt-8">
                    <a href="{{ route('dods.index') }}" class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:outline-none focus:border-gray-700 focus:ring focus:ring-gray-200 active:bg-gray-600 disabled:opacity-25 transition">Voltar</a>
                    
                    <div class="w-full md:w-auto flex flex-col md:flex-row gap-2">
                        @can('returnToDicom', $dod)
                            <button type="button" @click="showReturnModal = true" class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none focus:border-red-700 focus:ring focus:ring-red-200 active:bg-red-600 disabled:opacity-25 transition">
                                Retornar para DICOM
                            </button>
                        @endcan
                        
                        {{-- Disabled buttons are often frustrating, considering using tooltip --}}
                        <button type="button" class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2 bg-white border border-red-300 rounded-md font-semibold text-xs text-red-400 uppercase tracking-widest cursor-not-allowed opacity-50" disabled>
                            Rejeitar (Falta Saldo)
                        </button>

                        <button type="submit" class="w-full md:w-auto inline-flex justify-center items-center px-6 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:border-green-700 focus:ring focus:ring-green-200 active:bg-green-600 disabled:opacity-25 transition">
                            <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                            Bloquear Saldo e Aceitar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Retornar para DICOM -->
    <div x-cloak x-show="showReturnModal" class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showReturnModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="showReturnModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showReturnModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="{{ route('dods.returnToDicom', $dod) }}" method="POST">
                    @csrf
                    <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" id="modal-title">
                                    Retornar para DICOM - DOD #{{ $dod->id }}
                                </h3>
                                <div class="mt-4">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Observação (obrigatório)</label>
                                    <textarea name="observacao" class="w-full shadow-sm focus:ring-red-500 focus:border-red-500 block sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Retornar para DICOM
                        </button>
                        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="showReturnModal = false">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
