@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{
    codigo: '',
    formatarCodigo(numeros) {
        if (!numeros || numeros.length < 6) return numeros;
        
        let formatado = numeros[0] + '.' + 
                       numeros[1] + '.' + 
                       numeros.substring(2, 4) + '.' + 
                       numeros.substring(4, 6);
        
        if (numeros.length > 6) {
            formatado += '.' + numeros.substring(6);
        }
        
        return formatado;
    },
    get preview() {
        let valor = this.codigo.replace(/\D/g, '');
        if (valor.length >= 6) {
            let formatado = this.formatarCodigo(valor);
            let elemento = valor.substring(0, 6);
            return {
                valid: true,
                html: `<strong>Visualização:</strong> <code class='font-mono font-bold'>${formatado}</code><br><strong>Elemento (6 dígitos):</strong> <code class='font-mono font-bold'>${elemento}</code>`
            };
        } else if (valor.length > 0) {
            return {
                valid: false,
                html: 'Insira pelo menos 6 dígitos para formar um elemento completo.'
            };
        }
        return null;
    }
}">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Nova Classificação de Despesa
        </h2>
    </div>

    @if($errors->any())
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
        <div class="p-6">
            <form action="{{ route('classificacoes.store') }}" method="POST" id="formNatureza">
                @csrf

                <div class="mb-6">
                    <label for="codigo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Código da Classificação <span class="text-red-500">*</span></label>
                    <input type="text" name="codigo" id="codigo" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" 
                           x-model="codigo"
                           @input="codigo = $event.target.value.replace(/\D/g, '')"
                           placeholder="Digite apenas números (ex: 33903024)"
                           maxlength="20"
                           required>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Digite apenas números. O sistema formatará automaticamente com pontos.<br>
                        Mínimo: 6 dígitos (elemento). Máximo: até subelemento (ex: 33903024 → 3.3.90.30.24)
                    </p>
                    
                    <template x-if="preview">
                        <div class="mt-3 p-3 rounded-md border" :class="preview.valid ? 'bg-blue-50 border-blue-200 text-blue-800 dark:bg-blue-900/30 dark:border-blue-800 dark:text-blue-200' : 'bg-yellow-50 border-yellow-200 text-yellow-800 dark:bg-yellow-900/30 dark:border-yellow-800 dark:text-yellow-200'">
                            <div x-html="preview.html"></div>
                        </div>
                    </template>
                </div>

                <div class="mb-6">
                    <label for="descricao" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrição <span class="text-red-500">*</span></label>
                    <input type="text" name="descricao" id="descricao" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" 
                           value="{{ old('descricao') }}" 
                           placeholder="Ex: Material de Consumo"
                           maxlength="255"
                           required>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('classificacoes.index') }}" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">Cancelar</a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">Salvar Classificação</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
