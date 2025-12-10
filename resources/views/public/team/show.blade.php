<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $team->name }} - Transparência</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-100 min-h-screen">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0 bg-gray-100">

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg mb-6">
                <!-- Header -->
                <div class="flex flex-col items-center mb-6">
                    @if($team->logo_path)
                        <img src="{{ Storage::url($team->logo_path) }}" alt="Logo" class="h-20 w-20 object-contain mb-4">
                    @endif
                    <h1 class="text-2xl font-bold text-gray-800 text-center">{{ $team->name }}</h1>
                    <span class="text-xs text-green-600 font-bold uppercase tracking-widest mt-1">Portal de Transparência</span>
                </div>

                <!-- Last Update Info -->
                @if($lastUpdate)
                    <div class="mb-6 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            Atualizado em: {{ \Carbon\Carbon::parse($lastUpdate)->format('d/m/Y H:i') }}
                        </span>
                    </div>
                @endif

                <!-- Main Metrics -->
                <div class="rounded-xl p-6 text-white mb-6 shadow-lg" style="background-color: #16a34a; color: white;">
                    <div class="text-green-100 text-sm font-semibold uppercase tracking-wider mb-1" style="color: #dcfce7;">Saldo em Caixa</div>
                    <div class="text-4xl font-extrabold flex items-center text-white" style="color: white;">
                        R$ {{ number_format($currentBalance, 2, ',', '.') }}
                    </div>
                </div>

                <!-- Secondary Metrics -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <div class="text-gray-500 text-xs font-bold uppercase mb-1">Entradas ({{ $year }})</div>
                        <div class="text-lg font-bold text-green-600">
                             R$ {{ number_format($yearIncome, 2, ',', '.') }}
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <div class="text-gray-500 text-xs font-bold uppercase mb-1">Saídas ({{ $year }})</div>
                        <div class="text-lg font-bold text-red-600">
                             R$ {{ number_format($yearExpense, 2, ',', '.') }}
                        </div>
                    </div>
                </div>

                <!-- Monthly Payment Section -->
                <div class="mt-8">

                    <!-- Filter Block -->
                    <div class="bg-white rounded-lg shadow-sm p-4 mb-6 border border-gray-200">
                        <h3 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide border-b pb-2">Consultar Mensalidades ({{ $year }})</h3>

                        <form method="GET" action="" class="grid grid-cols-1 gap-3">
                            <!-- Month Select -->
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Mês de Referência</label>
                                <select name="month" onchange="this.form.submit()" class="block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm text-sm">
                                    <option value="" {{ is_null($selectedMonth) ? 'selected' : '' }}>Todos os Meses</option>
                                    @foreach(range(1, 12) as $m)
                                        <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                                            {{ ucfirst(\Carbon\Carbon::create()->month($m)->translatedFormat('F')) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Player Select -->
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Filtrar por Jogador</label>
                                <select name="player_id" onchange="this.form.submit()" class="block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm text-sm">
                                    <option value="">Todos os Jogadores</option>
                                    @foreach($allPlayers as $p)
                                        <option value="{{ $p->id }}" {{ $selectedPlayerId == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>

                    <!-- Legend -->
                    <!-- Legend -->
                    <div class="flex flex-wrap gap-4 mb-4 text-xs text-gray-500 justify-center bg-gray-50 p-2 rounded-md border border-gray-100">
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4" style="color: #2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Pago (Pix)</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4" style="color: #16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Pago (Dinheiro)</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4" style="color: #f87171;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span>Atrasado</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4" style="color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                            <span>Em Aberto</span>
                        </div>
                    </div>

                    <!-- List -->
                    @if(count($playerStatus) > 0)

                        <!-- Top Info / Warnings -->
                        <div class="mb-4">
                            <div class="bg-gray-50 rounded-lg p-2 text-center text-xs text-gray-400 mb-2">
                                 @if($selectedPlayerId && is_null($selectedMonth))
                                    Exibindo histórico de <strong>{{ $playerStatus->first()['sub_label'] }}</strong> em {{ $year }}
                                 @elseif(!is_null($selectedMonth))
                                    Exibindo status de <strong>{{ ucfirst(\Carbon\Carbon::create()->month($selectedMonth)->translatedFormat('F')) }}</strong>
                                 @endif
                            </div>

                            <!-- Specific Player Past Overdue Warning (when viewing history) -->
                            @if($selectedPlayerId && in_array($selectedPlayerId, $pastOverduePlayerIds))
                                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded-lg text-xs flex items-center justify-center mb-2" style="background-color: #fef2f2; color: #b91c1c; border-color: #fecaca;">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    Este jogador possui pendências de anos anteriores.
                                </div>
                            @endif
                        </div>

                        <ul class="space-y-4">
                            @foreach($playerStatus as $item)
                            <li class="flex items-center justify-between px-4 py-3 rounded-lg border {{ $item['status'] == 'paid' ? 'bg-green-50 border-green-100' : ($item['status'] == 'overdue' ? 'bg-red-50 border-red-100' : 'bg-white border-gray-100') }}">
                                <div class="flex flex-col">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="font-medium text-gray-700">{{ $item['label'] }}</span>

                                        <!-- Past Overdue Badge (Only relevant when listing players, i.e., NOT filtering by just player) -->
                                        @if(!empty($item['has_past_overdue']) && !$selectedPlayerId)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-red-100 text-red-800" style="background-color: #fee2e2; color: #991b1b;">
                                                ! Pendência Anterior
                                            </span>
                                        @endif
                                    </div>
                                    @if(isset($item['sub_label']) && $item['sub_label'] != $item['label'])
                                       <!-- Optional sublabel if we decide to show it explicitly -->
                                    @endif
                                </div>

                                @if($item['status'] == 'paid')
                                    @if($item['payment_method'] == 'pix')
                                        <!-- Pix Icon -->
                                        <span class="flex items-center text-sm font-bold" style="color: #2563eb;">
                                            <span class="mr-1 text-xs uppercase hidden sm:inline">Pix</span>
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </span>
                                    @else
                                        <!-- Money Icon (Green Check) -->
                                        <span class="flex items-center text-sm font-bold" style="color: #16a34a;">
                                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </span>
                                    @endif
                                @elseif($item['status'] == 'overdue')
                                    <!-- Overdue X -->
                                    <span class="flex items-center text-sm" style="color: #f87171;">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </span>
                                @else
                                    <!-- Open Dash -->
                                    <span class="flex items-center text-sm" style="color: #9ca3af;">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </span>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center text-gray-400 py-4 text-sm">
                            Nenhum registro encontrado para este filtro.
                        </div>
                    @endif
                </div>

                <div class="mt-8 text-center text-xs text-gray-400">
                    Dados transparentes via FinanceiroFC
                </div>

            </div>
        </div>
    </body>
</html>
