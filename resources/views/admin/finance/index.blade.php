<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lançamentos - {{ $team->name ?? 'Time' }}
            </h2>

            <div class="flex gap-2">
                 <button class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm"
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'create-transaction-modal')">
                    + Novo Lançamento
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Totals Block (5 Columns Side-by-Side) -->
            <div class="flex flex-row gap-4 mb-6 w-full">
                <!-- Incomes (Lançamentos) -->
                <div class="w-1/5 bg-green-50 border border-green-200 shadow-sm rounded-lg p-4 flex flex-col items-center justify-center text-center">
                    <div class="text-green-800 text-xs font-bold uppercase tracking-wider mb-1">Entradas (Lanc.)</div>
                    <div class="text-xl font-bold text-green-700">
                        R$ {{ number_format($totalIncome, 2, ',', '.') }}
                    </div>
                </div>

                <!-- Expenses (Lançamentos) -->
                <div class="w-1/5 bg-red-50 border border-red-200 shadow-sm rounded-lg p-4 flex flex-col items-center justify-center text-center">
                    <div class="text-red-800 text-xs font-bold uppercase tracking-wider mb-1">Despesas (Lanc.)</div>
                    <div class="text-xl font-bold text-red-700">
                         R$ {{ number_format($totalExpense, 2, ',', '.') }}
                    </div>
                </div>

                <!-- Balance (Lançamentos) -->
                <div class="w-1/5 bg-white border border-gray-200 shadow-sm rounded-lg p-4 flex flex-col items-center justify-center text-center">
                     <div class="text-gray-600 text-xs font-bold uppercase tracking-wider mb-1">Saldo Lanc.</div>
                     <div class="text-xl font-bold {{ $transactionsBalance >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                        R$ {{ number_format($transactionsBalance, 2, ',', '.') }}
                    </div>
                </div>

                <!-- Monthly Fees Balance -->
                <div class="w-1/5 bg-indigo-50 border border-indigo-200 shadow-sm rounded-lg p-4 flex flex-col items-center justify-center text-center">
                    <div class="text-indigo-800 text-xs font-bold uppercase tracking-wider mb-1">Saldo Mensalidades</div>
                    <div class="text-xl font-bold text-indigo-700">
                        R$ {{ number_format($totalMonthlyFees, 2, ',', '.') }}
                    </div>
                </div>

                <!-- Grand Total -->
                <div class="w-1/5 bg-gray-800 border border-gray-700 shadow-sm rounded-lg p-4 flex flex-col items-center justify-center text-center">
                    <div class="text-gray-300 text-xs font-bold uppercase tracking-wider mb-1">Saldo Geral</div>
                    <div class="text-xl font-bold text-white">
                        R$ {{ number_format($grandTotal, 2, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- Filters Block -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Filtros</h3>
                </div>
                <form method="GET" action="{{ route('admin.finance.index') }}" class="flex flex-wrap items-end gap-4">
                    <!-- Year -->
                    <div class="w-full sm:w-32">
                        <x-input-label for="year" value="Ano" />
                        <select name="year" id="year" class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">Todos</option>
                            @foreach($availableYears as $y)
                                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Month -->
                    <div class="w-full sm:w-32">
                        <x-input-label for="month" value="Mês" />
                        <select name="month" id="month" class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">Todos</option>
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Type -->
                    <div class="w-full sm:w-32">
                        <x-input-label for="type" value="Tipo" />
                        <select name="type" id="type" class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">Todos</option>
                            <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Entradas</option>
                            <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Saídas</option>
                        </select>
                    </div>
                    <!-- Status -->
                    <div class="w-full sm:w-32">
                        <x-input-label for="status" value="Status" />
                        <select name="status" id="status" class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">Todos</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Pago</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendente</option>
                        </select>
                    </div>
                    <!-- Button -->
                    <div class="pb-0.5">
                        <x-primary-button class="h-[38px] text-xs px-4">
                            Filtrar
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoria</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($records as $record)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $record->due_date->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($record->type === 'income')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Entrada
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Saída
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $record->description ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $record->category ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{ $record->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                        R$ {{ number_format($record->amount, 2, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($record->paid_date)
                                            <span class="text-green-600 font-bold text-xs">PAGO</span>
                                        @else
                                            <span class="text-yellow-600 font-bold text-xs">PENDENTE</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button
                                            x-data=""
                                            x-on:click.prevent="$dispatch('open-modal', 'edit-transaction-modal'); $dispatch('set-edit-data', {{ $record }})"
                                            class="text-indigo-600 hover:text-indigo-900 ml-2" title="Editar">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <form action="{{ route('admin.finance.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja apagar?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 ml-2" title="Apagar">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">Nenhum registro encontrado.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-50 border-t border-gray-200">
                                <!-- Footer if needed, but we have cards now -->
                            </tfoot>
                        </table>
                        <div class="mt-4">
                            {{ $records->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Create Transaction Modal (Unified) -->
    <x-modal name="create-transaction-modal" :show="false" focusable>
        <form method="post" action="{{ route('admin.finance.store') }}" class="p-6" x-data="{ type: 'expense' }">
            @csrf
            <input type="hidden" name="team_id" value="{{ $team->id }}">

            <h2 class="text-lg font-medium text-gray-900 mb-4">Novo Lançamento</h2>

            <div class="grid grid-cols-1 gap-4">
                <div>
                     <x-input-label value="Tipo de Lançamento" />
                     <select name="type" x-model="type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm font-bold">
                        <option value="expense">Saída (Despesa)</option>
                        <option value="income">Entrada (Receita)</option>
                     </select>
                </div>

                <div x-show="type === 'income'">
                    <x-input-label value="Jogador (Opcional)" />
                    <select name="player_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">-- Selecione --</option>
                        @foreach(\App\Models\Player::where('team_id', $team->id)->get() as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                 <div>
                     <x-input-label value="Categoria" />
                     <x-text-input name="category" type="text" class="mt-1 block w-full" placeholder="Ex: Mensalidade, Campo..." required />
                </div>

                <div>
                     <x-input-label value="Valor (R$)" />
                     <x-text-input name="amount" type="number" step="0.01" class="mt-1 block w-full" required />
                </div>

                <div>
                     <x-input-label value="Data Vencimento" />
                     <x-text-input name="due_date" type="date" class="mt-1 block w-full" value="{{ date('Y-m-d') }}" required />
                </div>

                <div>
                     <x-input-label value="Descrição" />
                     <x-text-input name="description" type="text" class="mt-1 block w-full" />
                </div>

                <div class="block">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_paid" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" checked onchange="document.getElementById('transaction_paid_date').value = this.checked ? '{{ date('Y-m-d') }}' : ''">
                        <span class="ml-2 text-sm text-gray-600">Já pago/recebido?</span>
                    </label>
                    <input type="hidden" name="paid_date" id="transaction_paid_date" value="{{ date('Y-m-d') }}">
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                <x-primary-button class="ml-3">Salvar</x-primary-button>
            </div>
        </form>
    </x-modal>


    <!-- Edit Transaction Modal -->
    <x-modal name="edit-transaction-modal" :show="false" focusable>
        <form method="post" action="#" class="p-6"
              x-data="{
                  id: '',
                  type: 'expense',
                  description: '',
                  category: '',
                  amount: '',
                  due_date: '',
                  paid_date: '',
                  player_id: '',
                  is_paid: false,
                  actionUrl: ''
              }"
              x-on:set-edit-data.window="
                  id = $event.detail.id;
                  type = $event.detail.type;
                  description = $event.detail.description;
                  category = $event.detail.category;
                  amount = $event.detail.amount;
                  due_date = $event.detail.due_date.split('T')[0];
                  paid_date = $event.detail.paid_date ? $event.detail.paid_date.split('T')[0] : '';
                  player_id = $event.detail.player_id;
                  is_paid = !!paid_date;
                  actionUrl = '{{ route('admin.finance.update', ':id') }}'.replace(':id', id);
              "
              x-bind:action="actionUrl">
            @csrf
            @method('PUT')

            <h2 class="text-lg font-medium text-gray-900 mb-4">Editar Lançamento</h2>

            <div class="grid grid-cols-1 gap-4">
                <div>
                     <x-input-label value="Tipo de Lançamento" />
                     <select name="type" x-model="type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm font-bold">
                        <option value="expense">Saída (Despesa)</option>
                        <option value="income">Entrada (Receita)</option>
                     </select>
                </div>

                <div x-show="type === 'income'">
                    <x-input-label value="Jogador (Opcional)" />
                    <select name="player_id" x-model="player_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">-- Selecione --</option>
                        @foreach(\App\Models\Player::where('team_id', $team->id)->get() as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                 <div>
                     <x-input-label value="Categoria" />
                     <x-text-input name="category" type="text" x-model="category" class="mt-1 block w-full" required />
                </div>

                <div>
                     <x-input-label value="Valor (R$)" />
                     <x-text-input name="amount" type="number" step="0.01" x-model="amount" class="mt-1 block w-full" required />
                </div>

                <div>
                     <x-input-label value="Data Vencimento" />
                     <x-text-input name="due_date" type="date" x-model="due_date" class="mt-1 block w-full" required />
                </div>

                <div>
                     <x-input-label value="Descrição" />
                     <x-text-input name="description" type="text" x-model="description" class="mt-1 block w-full" />
                </div>

                <div class="block">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_paid" value="1" x-model="is_paid" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                               x-on:change="paid_date = is_paid ? '{{ date('Y-m-d') }}' : ''">
                        <span class="ml-2 text-sm text-gray-600">Já pago/recebido?</span>
                    </label>
                    <input type="hidden" name="paid_date" x-model="paid_date">
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                <x-primary-button class="ml-3">Salvar Alterações</x-primary-button>
            </div>
        </form>
    </x-modal>

    <!-- Settings Modal -->
    <x-modal name="settings-modal" :show="false" focusable>
        <form method="post" action="{{ route('admin.finance.settings') }}" class="p-6">
            @csrf
            <input type="hidden" name="team_id" value="{{ $team->id ?? '' }}">

            <h2 class="text-lg font-medium text-gray-900 mb-4">Configurar Mensalidade</h2>

            <div class="mt-4">
                <x-input-label for="monthly_fee" value="Valor Padrão da Mensalidade (R$)" />
                <x-text-input id="monthly_fee" name="monthly_fee" type="number" step="0.01" class="mt-1 block w-full" value="{{ $team->monthly_fee }}" required />
                <p class="text-sm text-gray-500 mt-1">Este valor será usado na geração automática.</p>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                <x-primary-button class="ml-3">Salvar Configuração</x-primary-button>
            </div>
        </form>
    </x-modal>

</x-app-layout>
