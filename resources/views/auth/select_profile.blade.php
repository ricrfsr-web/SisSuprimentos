@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-gray-100">
            Selecione o Perfil
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
            Escolha com qual perfil deseja acessar o sistema
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white dark:bg-gray-800 py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <form action="{{ route('auth.setProfile') }}" method="POST">
                @csrf
                
                <div class="space-y-4 mb-6">
                    @foreach($profiles as $p)
                        <div class="flex items-center">
                            <input id="profile-{{ $p->slug }}" name="profile" type="radio" value="{{ $p->slug }}" 
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 dark:bg-gray-700">
                            <label for="profile-{{ $p->slug }}" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ ucfirst($p->name) }}
                            </label>
                        </div>
                    @endforeach
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Entrar com Perfil Selecionado
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
