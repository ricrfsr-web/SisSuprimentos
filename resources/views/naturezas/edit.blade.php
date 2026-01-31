@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
            Editar Natureza de Despesa
        </h2>
        <a href="{{ route('naturezas.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Voltar
        </a>
    </div>

    @if($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-500 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            <span class="font-bold text-gray-700 dark:text-gray-200">Dados da Natureza</span>
        </div>
        
        <form action="{{ route('naturezas.update', $natureza) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 gap-6">
                <!-- Código -->
                <div>
                    <label for="codigo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Código (8 dígitos) *</label>
                    <input type="text" name="codigo" id="codigo" 
                           class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50 font-mono"
                           value="{{ old('codigo', $natureza->codigo) }}" required maxlength="8" pattern="\d{8}">
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Digite apenas números, sem pontos ou traços.</p>
                </div>

                <!-- Elemento (Auto-preenchido via JS ou apenas informativo) -->
                <div>
                    <label for="elemento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Elemento (6 primeiros dígitos)</label>
                    <input type="text" id="elemento" 
                           class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-100 dark:text-gray-500 shadow-sm bg-gray-50"
                           value="{{ $natureza->elemento }}" disabled>
                </div>

                <!-- Descrição -->
                <div>
                    <label for="descricao" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrição *</label>
                    <textarea name="descricao" id="descricao" rows="3" 
                              class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"
                              required>{{ old('descricao', $natureza->descricao) }}</textarea>
                </div>

                <!-- Status -->
                <div class="flex items-center">
                    <input type="checkbox" name="ativo" id="ativo" value="1" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                           {{ old('ativo', $natureza->ativo) ? 'checked' : '' }}>
                    <label for="ativo" class="ml-2 block text-sm text-gray-900 dark:text-gray-100">
                        Ativo
                    </label>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Script simples para atualizar o campo "Elemento" quando o "Código" mudar
    document.getElementById('codigo').addEventListener('input', function(e) {
        const codigo = e.target.value;
        const elementoInput = document.getElementById('elemento');
        if (codigo.length >= 6) {
            elementoInput.value = codigo.substring(0, 6);
        } else {
            elementoInput.value = '';
        }
    });
</script>
@endsection
