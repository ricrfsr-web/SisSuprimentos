<!doctype html>
<html lang="pt-br" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SisSuprimentos - UNILA</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    {{-- Tailwind CSS via CDN (Ambiente Docker sem NPM) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                },
            },
        }
    </script>

    {{-- Alpine.js Plugins --}}
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>

    {{-- Alpine.js Core --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full antialiased text-gray-900 dark:text-gray-100 dark:bg-gray-900">
    
    <nav x-data="{ open: false }" class="bg-blue-600 dark:bg-blue-800 shadow-md mb-8">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Esquerda -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <a href="{{ url('/') }}" class="text-white font-bold text-xl flex items-center gap-2">
                            <i class="bi bi-box-seam"></i> SisSuprimentos
                        </a>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            @auth
                                @php $selected = Auth::user()->selectedProfile() ?? Auth::user()->role; @endphp

                                <a href="{{ route('welcome') }}" 
                                   class="{{ request()->routeIs('welcome') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                    <i class="bi bi-house-door"></i> Início
                                </a>

                                @if($selected === 'demandante')
                                    <a href="{{ route('dods.index') }}" class="{{ request()->routeIs('dods.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                        <i class="bi bi-file-text"></i> Demandas
                                    </a>
                                @endif

                                @if($selected === 'gestor')
                                    <a href="{{ route('dods.index') }}" class="{{ request()->routeIs('dods.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-file-text"></i> Demandas </a>
                                    <a href="{{ route('suprimentos.index') }}" class="{{ request()->routeIs('suprimentos.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-wallet2"></i> Suprimentos </a>
                                    <a href="{{ route('dashboard.gestor') }}" class="{{ request()->routeIs('dashboard.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-speedometer2"></i> Dashboard </a>
                                    <a href="{{ route('fracionamento.index') }}" class="{{ request()->routeIs('fracionamento.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-pie-chart"></i> Fracionamento </a>
                                    <a href="#" class="text-blue-100 hover:bg-blue-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-graph-up"></i> Relatórios </a>
                                    <a href="{{ route('classificacoes.index') }}" class="{{ request()->routeIs('classificacoes.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-tags"></i> Classificações </a>
                                    <a href="http://localhost:8001/admin/profiles" target="_blank" class="text-blue-100 hover:bg-blue-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-person-badge"></i> Perfis </a>
                                @endif

                                @if($selected === 'suprido')
                                    <a href="{{ route('dods.index') }}" class="{{ request()->routeIs('dods.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-file-text"></i> Demandas </a>
                                    <a href="{{ route('suprimentos.index') }}" class="{{ request()->routeIs('suprimentos.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-wallet2"></i> Suprimentos </a>
                                @endif

                                @if($selected === 'ordenador')
                                    <a href="{{ route('dods.index') }}" class="{{ request()->routeIs('dods.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-file-text"></i> Demandas </a>
                                    <a href="{{ route('suprimentos.index') }}" class="{{ request()->routeIs('suprimentos.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-wallet2"></i> Suprimentos </a>
                                    <a href="{{ route('dashboard.gestor') }}" class="{{ request()->routeIs('dashboard.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-speedometer2"></i> Dashboard </a>
                                    <a href="#" class="text-blue-100 hover:bg-blue-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-graph-up"></i> Relatórios </a>
                                @endif

                                @if($selected === 'conformidade')
                                    <a href="{{ route('dods.index') }}" class="{{ request()->routeIs('dods.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-file-text"></i> Demandas </a>
                                    <a href="{{ route('suprimentos.index') }}" class="{{ request()->routeIs('suprimentos.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-wallet2"></i> Suprimentos </a>
                                    <a href="{{ route('dashboard.gestor') }}" class="{{ request()->routeIs('dashboard.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-speedometer2"></i> Dashboard </a>
                                    <a href="#" class="text-blue-100 hover:bg-blue-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-graph-up"></i> Relatórios </a>
                                    <a href="{{ route('classificacoes.index') }}" class="{{ request()->routeIs('classificacoes.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-tags"></i> Classificações </a>
                                @endif

                                @if($selected === 'admin')
                                    <a href="{{ route('dods.index') }}" class="{{ request()->routeIs('dods.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-file-text"></i> Demandas </a>
                                    <a href="{{ route('suprimentos.index') }}" class="{{ request()->routeIs('suprimentos.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-wallet2"></i> Suprimentos </a>
                                    <a href="{{ route('dashboard.gestor') }}" class="{{ request()->routeIs('dashboard.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-speedometer2"></i> Dashboard </a>
                                    <a href="{{ route('fracionamento.index') }}" class="{{ request()->routeIs('fracionamento.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-pie-chart"></i> Fracionamento </a>
                                    <a href="#" class="text-blue-100 hover:bg-blue-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-graph-up"></i> Relatórios </a>
                                    <a href="{{ route('classificacoes.index') }}" class="{{ request()->routeIs('classificacoes.*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-500 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-tags"></i> Classificações </a>
                                    <a href="http://localhost:8001/admin/profiles" target="_blank" class="text-blue-100 hover:bg-blue-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-person-badge"></i> Perfis </a>
                                    <a href="http://localhost:8001/admin" target="_blank" class="text-blue-100 hover:bg-blue-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors"> <i class="bi bi-gear"></i> Administração </a>
                                @endif

                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Direita -->
                <div class="hidden md:block">
                    <div class="ml-4 flex items-center md:ml-6 space-x-3">
                        @auth
                            <button id="darkModeToggle" class="text-blue-200 hover:text-white p-2 rounded-full transition-colors">
                                <i class="bi bi-moon-stars" id="darkModeIcon"></i>
                            </button>

                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" type="button" class="max-w-xs bg-blue-600 rounded-full flex items-center text-sm text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-blue-600 focus:ring-white p-1 hover:bg-blue-500 transition-colors">
                                    <i class="bi bi-person-circle text-xl mr-2"></i> {{ Auth::user()->name }}
                                    <svg class="ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </button>
                                
                                <div x-show="open" @click.away="open = false" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 focus:outline-none z-50" style="display: none;">
                                    
                                    <div class="px-4 py-2 border-b dark:border-gray-700">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Perfil:</p>
                                        <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ ucfirst($current_profile ?? Auth::user()->role) }}</p>
                                    </div>
                                    
                                    <a href="{{ route('welcome') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <i class="bi bi-house-door mr-2"></i> Página Inicial
                                    </a>

                                    @if(Auth::user()->role === 'admin')
                                        <a href="http://localhost:8001/admin" target="_blank" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                            <i class="bi bi-shield-lock mr-2"></i> Painel Admin
                                        </a>
                                    @endif

                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                                            <i class="bi bi-box-arrow-right mr-2"></i> Sair
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Entrar</a>
                        @endauth
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="-mr-2 flex md:hidden">
                    <button @click="open = !open" type="button" class="bg-blue-600 inline-flex items-center justify-center p-2 rounded-md text-blue-200 hover:text-white hover:bg-blue-500 focus:outline-none">
                        <span class="sr-only">Abrir menu</span>
                        <svg x-show="!open" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        <svg x-show="open" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div x-show="open" x-collapse class="md:hidden bg-blue-700">
             <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                 @auth
                    <a href="{{ route('welcome') }}" class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-blue-600">Início</a>
                    
                    @if(in_array($selected, ['demandante', 'gestor', 'suprido', 'ordenador', 'conformidade', 'admin']))
                        <a href="{{ route('dods.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-100 hover:text-white hover:bg-blue-600">Demandas</a>
                    @endif

                    @if(in_array($selected, ['gestor', 'suprido', 'ordenador', 'conformidade', 'admin']))
                        <a href="{{ route('suprimentos.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-100 hover:text-white hover:bg-blue-600">Suprimentos</a>
                    @endif

                    @if(in_array($selected, ['gestor', 'ordenador', 'conformidade', 'admin']))
                        <a href="{{ route('dashboard.gestor') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-100 hover:text-white hover:bg-blue-600">Dashboard</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-blue-100 hover:text-white hover:bg-blue-600">Relatórios</a>
                    @endif

                    @if(in_array($selected, ['gestor', 'conformidade', 'admin']))
                        <a href="{{ route('classificacoes.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-100 hover:text-white hover:bg-blue-600">Classificações</a>
                    @endif
                    
                    @if(in_array($selected, ['gestor', 'admin']))
                        <a href="http://localhost:8001/admin/profiles" target="_blank" class="block px-3 py-2 rounded-md text-base font-medium text-blue-100 hover:text-white hover:bg-blue-600">Perfis</a>
                    @endif

                    @if($selected === 'admin')
                        <a href="http://localhost:8001/admin" target="_blank" class="block px-3 py-2 rounded-md text-base font-medium text-blue-100 hover:text-white hover:bg-blue-600">Administração</a>
                    @endif
                 @endauth
             </div>
             <!-- User Info Mobile -->
             @auth
                 <div class="pt-4 pb-4 border-t border-blue-800">
                    <div class="flex items-center px-5">
                        <div class="flex-shrink-0">
                            <i class="bi bi-person-circle text-3xl text-white"></i>
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium leading-none text-white">{{ Auth::user()->name }}</div>
                            <div class="text-sm font-medium leading-none text-blue-300 mt-1">{{ ucfirst($current_profile ?? Auth::user()->role) }}</div>
                        </div>
                    </div>
                    <div class="mt-3 px-2 space-y-1">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-blue-100 hover:text-white hover:bg-blue-600">Sair</button>
                        </form>
                    </div>
                 </div>
             @else
                 <div class="p-4 border-t border-blue-800">
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-blue-600 bg-white hover:bg-blue-50">Entrar</a>
                 </div>
             @endauth
        </div>
    </nav>

    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 rounded-md bg-green-50 p-4 border-l-4 border-green-500 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex">
                    <div class="flex-shrink-0"><i class="bi bi-check-circle text-green-500"></i></div>
                    <div class="ml-3 flex-1"><p class="text-sm text-green-700">{{ session('success') }}</p></div>
                    <div class="ml-3">
                         <button @click="show = false" class="text-green-500 hover:text-green-700 focus:outline-none"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="mb-4 rounded-md bg-red-50 p-4 border-l-4 border-red-500 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex">
                    <div class="flex-shrink-0"><i class="bi bi-exclamation-triangle text-red-500"></i></div>
                    <div class="ml-3 flex-1"><p class="text-sm text-red-700">{{ session('error') }}</p></div>
                     <div class="ml-3">
                         <button @click="show = false" class="text-red-500 hover:text-red-700 focus:outline-none"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>
            </div>
        @endif
        
        @if(session('info'))
            <div class="mb-4 rounded-md bg-blue-50 p-4 border-l-4 border-blue-500 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex">
                    <div class="flex-shrink-0"><i class="bi bi-info-circle text-blue-500"></i></div>
                    <div class="ml-3 flex-1"><p class="text-sm text-blue-700">{{ session('info') }}</p></div>
                     <div class="ml-3">
                         <button @click="show = false" class="text-blue-500 hover:text-blue-700 focus:outline-none"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>
            </div>
        @endif
        
        @if(session('warning'))
            <div class="mb-4 rounded-md bg-yellow-50 p-4 border-l-4 border-yellow-500 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex">
                    <div class="flex-shrink-0"><i class="bi bi-exclamation-circle text-yellow-500"></i></div>
                    <div class="ml-3 flex-1"><p class="text-sm text-yellow-700">{{ session('warning') }}</p></div>
                     <div class="ml-3">
                         <button @click="show = false" class="text-yellow-500 hover:text-yellow-700 focus:outline-none"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-md bg-red-50 p-4 border-l-4 border-red-500 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex">
                    <div class="flex-shrink-0"><i class="bi bi-exclamation-triangle text-red-500"></i></div>
                    <div class="ml-3 flex-1">
                        <strong class="text-sm text-red-800">Erro(s) encontrado(s):</strong>
                        <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="ml-3">
                         <button @click="show = false" class="text-red-500 hover:text-red-700 focus:outline-none"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>
            </div>
        @endif

        <main class="w-full mx-auto px-4 sm:px-6 lg:px-8"> 
            @yield('content')
            {{ $slot ?? '' }}
        </main>
        
        @yield('after')
    </div>

    @stack('scripts')
    
    <script>
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeIcon = document.getElementById('darkModeIcon');
        const html = document.documentElement;
        
        function setIcon(isDark) {
            if(darkModeIcon) darkModeIcon.className = isDark ? 'bi bi-sun' : 'bi bi-moon-stars';
        }

        // Verifica preferência salva ou do sistema
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
            setIcon(true);
        } else {
            html.classList.remove('dark');
            setIcon(false);
        }

        darkModeToggle?.addEventListener('click', () => {
            html.classList.toggle('dark');
            if (html.classList.contains('dark')) {
                localStorage.theme = 'dark';
                setIcon(true);
            } else {
                localStorage.theme = 'light';
                setIcon(false);
            }
        });
    </script>
</body>
</html>
