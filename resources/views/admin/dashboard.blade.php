<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard - {{ $team->name }}
            </h2>

            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <x-input-label for="year" class="sr-only" value="Ano" />
                <select name="year" onchange="this.form.submit()" class="block w-32 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Key Metrics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 relative z-20">
                <!-- Current Balance (All Time) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 {{ $currentBalance >= 0 ? 'border-blue-500' : 'border-red-500' }}">
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Saldo Atual (Geral)</div>
                    <div class="text-2xl font-bold {{ $currentBalance >= 0 ? 'text-blue-700' : 'text-red-700' }}">
                        R$ {{ number_format($currentBalance, 2, ',', '.') }}
                    </div>
                </div>

                <!-- Year Balance -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 {{ $yearBalance >= 0 ? 'border-green-500' : 'border-red-500' }}">
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Saldo de {{ $year }}</div>
                    <div class="text-2xl font-bold {{ $yearBalance >= 0 ? 'text-green-700' : 'text-red-700' }}">
                        R$ {{ number_format($yearBalance, 2, ',', '.') }}
                    </div>
                </div>

                <!-- Year Overdue Income (Em Atraso) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-orange-500">
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Em Atraso ({{ $year }})</div>
                    <div class="text-2xl font-bold text-orange-700">
                        R$ {{ number_format($overdueIncome, 2, ',', '.') }}
                    </div>
                    @if($overdueIncome > 0)
                        <div class="text-xs text-orange-600 mt-1">Mensalidades não pagas</div>
                    @endif
                </div>

                <!-- Year Expense (Total Spend) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Gasto Total em {{ $year }}</div>
                    <div class="text-2xl font-bold text-red-700">
                        R$ {{ number_format($yearExpense, 2, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- Charts & Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-4 relative z-10">

                <!-- Chart Section -->
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Despesas por Categoria ({{ $year }})</h3>
                    @if(count($expensesByCategory) > 0)
                        <div class="relative w-full h-80 overflow-hidden z-0" style="min-height: 320px;">
                            <canvas id="expensesChart"></canvas>
                        </div>
                    @else
                        <div class="h-64 flex items-center justify-center text-gray-400">
                            Nenhuma despesa registrada neste ano.
                        </div>
                    @endif
                </div>

                <!-- Actions / Closing Section -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Fechamento Anual</h3>
                    <p class="text-sm text-gray-600 mb-6">
                        O fechamento anual calcula o saldo final de <strong>{{ $year }}</strong> e transporta como saldo inicial para <strong>{{ $year + 1 }}</strong>.
                    </p>

                    @if($closingRecord)
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
                            <div class="text-sm text-blue-800 font-semibold mb-1">Status: Fechado</div>
                            <div class="text-xs text-blue-600">
                                Última atualização: {{ $closingRecord->updated_at->format('d/m/Y H:i') }}
                            </div>
                            <div class="text-sm mt-2">
                                Saldo Transportado: <strong>R$ {{ number_format($closingRecord->amount, 2, ',', '.') }}</strong> ({{ $closingRecord->type == 'income' ? 'Positivo' : 'Negativo' }})
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('admin.dashboard.close-year') }}" method="POST" onsubmit="return confirm('Deseja realizar o fechamento do ano de {{ $year }}? Isso irá atualizar o saldo inicial de {{ $year + 1 }}.');">
                        @csrf
                        <input type="hidden" name="year" value="{{ $year }}">
                        <x-primary-button class="w-full justify-center">
                            {{ $closingRecord ? 'Recalcular Fechamento' : 'Realizar Fechamento' }}
                        </x-primary-button>
                    </form>

                    <hr class="my-6 border-gray-100">

                    <h4 class="text-sm font-medium text-gray-900 mb-2">Resumo Rápido</h4>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex justify-between">
                            <span>Jogadores:</span>
                            <span class="font-bold">{{ $team->players()->count() }}</span>
                        </li>
                    </ul>

                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('expensesChart');
            if (ctx) {
                const data = @json($expensesByCategory);
                const labels = Object.keys(data);
                const values = Object.values(data);

                // Color Palette
                const backgroundColors = [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40',
                    '#C9CBCF', '#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEEAD'
                ];

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: backgroundColors,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    boxWidth: 12,
                                    font: { size: 11 }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
