@extends('layouts.app')

@section('content')
<div class="w-full mx-auto space-y-6">
    <x-card>
        <x-slot:title>
            <svg class="h-6 w-6 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Bem-vindo ao SisSuprimentos
        </x-slot:title>

        <x-alert type="info" :dismissible="false" class="mb-6">
            <strong>Olá, {{ $user->name }}!</strong><br>
            Você está acessando o sistema como <strong>{{ $roleDisplay }}</strong>.
        </x-alert>

        <h5 class="mt-4 mb-3 text-lg font-medium text-gray-900 dark:text-gray-100 flex items-center">
            <svg class="h-5 w-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            Documentação e Normas
        </h5>
        <p class="text-gray-500 dark:text-gray-400 mb-6">Acesse manuais e documentos normativos do sistema:</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Manual do Usuário -->
            <x-card class="h-full">
                <div class="text-center">
                    <div class="mb-4 flex justify-center">
                        <svg class="h-16 w-16 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h5 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Manual do Usuário</h5>
                    <p class="text-gray-500 dark:text-gray-400 mb-4 text-sm">
                        Guia completo sobre como utilizar o sistema de suprimentos
                    </p>
                    <x-button variant="primary" icon="download" disabled class="w-full sm:w-auto">
                        Em breve
                    </x-button>
                </div>
            </x-card>

            <!-- Normas e Procedimentos -->
            <x-card class="h-full">
                <div class="text-center">
                    <div class="mb-4 flex justify-center">
                        <svg class="h-16 w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    </div>
                    <h5 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Normas e Procedimentos</h5>
                    <p class="text-gray-500 dark:text-gray-400 mb-4 text-sm">
                        Normas internas e procedimentos operacionais padrão
                    </p>
                    <x-button variant="success" icon="download" disabled class="w-full sm:w-auto">
                        Em breve
                    </x-button>
                </div>
            </x-card>

            <!-- Legislação -->
            <x-card class="h-full">
                <div class="text-center">
                    <div class="mb-4 flex justify-center">
                        <svg class="h-16 w-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h5 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Legislação Aplicável</h5>
                    <p class="text-gray-500 dark:text-gray-400 mb-4 text-sm">
                        Leis, decretos e regulamentos sobre suprimentos
                    </p>
                    <x-button variant="danger" icon="download" disabled class="w-full sm:w-auto">
                        Em breve
                    </x-button>
                </div>
            </x-card>

            <!-- FAQ -->
            <x-card class="h-full">
                <div class="text-center">
                    <div class="mb-4 flex justify-center">
                        <svg class="h-16 w-16 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h5 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Perguntas Frequentes</h5>
                    <p class="text-gray-500 dark:text-gray-400 mb-4 text-sm">
                        Dúvidas comuns e respostas sobre o sistema
                    </p>
                    <x-button variant="warning" icon="question-circle" disabled class="w-full sm:w-auto">
                        Em breve
                    </x-button>
                </div>
            </x-card>
        </div>

        <hr class="border-gray-200 dark:border-gray-700 my-6">

        <div class="text-center">
            <p class="text-gray-500 dark:text-gray-400 mb-3 text-sm flex items-center justify-center">
                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 
                Os documentos estarão disponíveis em breve. Utilize o menu de navegação acima para acessar as funcionalidades do sistema.
            </p>
        </div>
    </x-card>
</div>
@endsection
