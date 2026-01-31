@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
            Editar Número do Processo - Suprimento #{{ $suprimento->id }}
        </h3>
    </div>

    @if($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-900/50 border-l-4 border-red-500 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700 dark:text-red-300">
                        {{ $errors->first() }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
        <div class="p-6">
            <form method="POST" action="{{ route('suprimentos.updateProcesso', $suprimento->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="processo_mae" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Processo Mãe</label>
                    <input type="text" name="processo_mae" id="processo_mae" 
                           value="{{ old('processo_mae', $suprimento->processo_mae) }}" required placeholder="Informe o número do processo"
                           class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @error('processo_mae')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6 bg-gray-50 dark:bg-gray-700 rounded-md p-4">
                    <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Detalhes do Suprimento</h4>
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-2 sm:grid-cols-2">
                        <div class="sm:col-span-1">
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Processo Atual</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-200 break-words">{{ $suprimento->processo_mae ?? 'Pendente' }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Valor Total</dt>
                            <dd class="mt-1 text-sm font-bold text-green-600 dark:text-green-400">R$ {{ number_format($suprimento->valor_total, 2, ',', '.') }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Status</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-200">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    {{ ucfirst(str_replace('_', ' ', $suprimento->status)) }}
                                </span>
                            </dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Período</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-200">
                                {{ $suprimento->data_inicio ? \Carbon\Carbon::parse($suprimento->data_inicio)->format('d/m/Y') : '-' }} até 
                                {{ $suprimento->data_fim ? \Carbon\Carbon::parse($suprimento->data_fim)->format('d/m/Y') : '-' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('suprimentos.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancelar
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Salvar Processo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
