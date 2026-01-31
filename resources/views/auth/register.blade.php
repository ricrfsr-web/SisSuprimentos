@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-6 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-gray-100">
            Confirmação de Cadastro
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
            Complete seus dados para acessar o sistema
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-2xl">
        <div class="bg-white dark:bg-gray-800 py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('register.perform', $token) }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        E-mail
                    </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" value="{{ $userData['email'] ?? '' }}" disabled class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-gray-100 dark:bg-gray-700 dark:text-gray-400 text-gray-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nome Completo
                        </label>
                        <div class="mt-1">
                            <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $userData['full_name'] ?? '') }}" required class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label for="alias" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Alias (Primeiro e Último)
                        </label>
                        <div class="mt-1">
                            <input id="alias" name="alias" type="text" value="{{ old('alias', $userData['alias'] ?? '') }}" class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            CPF
                        </label>
                        <div class="mt-1">
                            <input id="cpf" name="cpf" type="text" value="{{ old('cpf', $userData['cpf'] ?? '') }}" class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label for="siape" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            SIAPE
                        </label>
                        <div class="mt-1">
                            <input id="siape" name="siape" type="text" value="{{ old('siape', $userData['siape'] ?? '') }}" class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="lotacao_local" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Lotação Local
                        </label>
                        <div class="mt-1">
                            <input id="lotacao_local" name="lotacao_local" type="text" value="{{ old('lotacao_local', $userData['lotacao_local'] ?? '') }}" class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label for="lotacao_macro" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Lotação Macro
                        </label>
                        <div class="mt-1">
                            <input id="lotacao_macro" name="lotacao_macro" type="text" value="{{ old('lotacao_macro', $userData['lotacao_macro'] ?? '') }}" class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                </div>

                <div class="rounded-md bg-blue-50 dark:bg-blue-900/30 p-4 border border-blue-100 dark:border-blue-800">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3 flex-1 md:flex md:justify-between">
                            <p class="text-sm text-blue-700 dark:text-blue-300">
                                <span class="font-bold">Perfil padrão:</span> Demandante<br>
                                Após o cadastro, você poderá solicitar acesso a funcionalidades avançadas.
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Definir Senha
                    </label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Confirmar Senha
                    </label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        Finalizar Cadastro e Acessar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
