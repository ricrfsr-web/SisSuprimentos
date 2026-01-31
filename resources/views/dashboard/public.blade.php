<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Público - Sistema de Suprimentos</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f3f4f6;
        }
        .stat-card {
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="text-gray-900 bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 flex items-center justify-center gap-2">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                Dashboard Público - Gestão de Suprimentos
            </h2>
            <p class="text-gray-500 mt-2">Dados em tempo real do sistema de suprimentos</p>
        </div>

        {{-- Cards de Resumo --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Suprimentos -->
            <div class="bg-blue-600 text-white rounded-lg shadow-lg p-6 stat-card text-center">
                <div class="flex justify-center mb-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <h6 class="text-lg font-medium">Suprimentos</h6>
                <h2 class="text-4xl font-bold my-2">{{ $totalSuprimentos }}</h2>
                <div class="text-sm opacity-80">{{ $suprimentosAtivos }} ativos</div>
            </div>

            <!-- Pedidos -->
            <div class="bg-cyan-500 text-white rounded-lg shadow-lg p-6 stat-card text-center">
                <div class="flex justify-center mb-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <h6 class="text-lg font-medium">Pedidos</h6>
                <h2 class="text-4xl font-bold my-2">{{ $totalDods }}</h2>
                <div class="text-sm opacity-80">{{ $dodsComprados }} comprados</div>
            </div>

            <!-- Orçamento Total -->
            <div class="bg-green-600 text-white rounded-lg shadow-lg p-6 stat-card text-center">
                <div class="flex justify-center mb-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h6 class="text-lg font-medium">Orçamento Total</h6>
                <h2 class="text-4xl font-bold my-2">{{ number_format($saldoTotal / 1000, 0) }}k</h2>
                <div class="text-sm opacity-80">R$ {{ number_format($saldoTotal, 2, ',', '.') }}</div>
            </div>

            <!-- Disponível -->
            <div class="bg-yellow-500 text-white rounded-lg shadow-lg p-6 stat-card text-center">
                <div class="flex justify-center mb-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h6 class="text-lg font-medium">Disponível</h6>
                <h2 class="text-4xl font-bold my-2">{{ number_format($saldoDisponivel / 1000, 0) }}k</h2>
                <div class="text-sm opacity-80">R$ {{ number_format($saldoDisponivel, 2, ',', '.') }}</div>
            </div>
        </div>

        {{-- Gráfico de Execução --}}
        <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
            <div class="bg-blue-600 px-6 py-4 text-white font-bold flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Execução Orçamentária
            </div>
            <div class="p-6">
                <div class="relative pt-1 max-w-4xl mx-auto">
                    @php
                        $percentualExecutado = $saldoTotal > 0 ? ($saldoExecutado / $saldoTotal) * 100 : 0;
                        $percentualBloqueado = $saldoTotal > 0 ? ($saldoBloqueado / $saldoTotal) * 100 : 0;
                        $percentualLivre = $saldoTotal > 0 ? 100 - $percentualExecutado - $percentualBloqueado : 0;
                    @endphp
                    
                    <div class="flex mb-4 items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-green-600 bg-green-200">
                                Executado + Bloqueado
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-semibold inline-block text-green-600">
                                {{ number_format($percentualExecutado + $percentualBloqueado, 1) }}%
                            </span>
                        </div>
                    </div>
                    
                    <div class="overflow-hidden h-6 mb-4 text-xs flex rounded bg-gray-200">
                        <div style="width: {{ $percentualExecutado }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-green-500 hover:bg-green-600 transition" title="Executado: {{ number_format($percentualExecutado, 1) }}%">
                            {{ $percentualExecutado > 5 ? number_format($percentualExecutado, 0).'%' : '' }}
                        </div>
                        <div style="width: {{ $percentualBloqueado }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-yellow-500 hover:bg-yellow-600 transition" title="Bloqueado: {{ number_format($percentualBloqueado, 1) }}%">
                            {{ $percentualBloqueado > 5 ? number_format($percentualBloqueado, 0).'%' : '' }}
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <div class="w-3 h-3 bg-green-500 rounded-sm"></div> 
                            Executado: R$ {{ number_format($saldoExecutado, 2, ',', '.') }}
                        </div>
                        <div class="flex items-center justify-center gap-2">
                            <div class="w-3 h-3 bg-yellow-500 rounded-sm"></div> 
                            Bloqueado: R$ {{ number_format($saldoBloqueado, 2, ',', '.') }}
                        </div>
                        <div class="flex items-center justify-center gap-2">
                            <div class="w-3 h-3 bg-gray-200 border border-gray-400 rounded-sm"></div> 
                            Disponível: R$ {{ number_format($saldoDisponivel, 2, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabelas --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Últimos Suprimentos -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 font-bold text-gray-700">
                    Últimas Concessões
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Suprido</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($ultimosSuprimentos as $s)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $s->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ \Illuminate\Support\Str::words($s->user->name, 2, '') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ ucfirst($s->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Nenhum registro recente.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Últimos Pedidos -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 font-bold text-gray-700">
                    Últimos Pedidos de Compra
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Objeto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($ultimosDods as $d)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $d->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 truncate max-w-xs" title="{{ $d->objeto }}">{{ \Illuminate\Support\Str::limit($d->objeto, 30) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ ucfirst($d->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">Nenhum pedido recente.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="fixed bottom-2 right-2 text-xs text-gray-400 bg-white bg-opacity-80 p-1 rounded z-50">
        SisSuprimentos v2.0 &copy; {{ date('Y') }}
    </div>
</body>
</html>
