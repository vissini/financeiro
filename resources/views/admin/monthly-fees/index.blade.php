<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Mensalidades - {{ $team->name }}
            </h2>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.monthly-fees.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Ver Resumo
                </a>
                <x-primary-button class="ml-3"
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'generate-modal')">
                {{ __('Gerar Anual') }}
                </x-primary-button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Tabs -->
            <div class="mb-4 border-b border-gray-200">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" role="tablist">
                    @foreach($years as $y)
                        <li class="me-2" role="presentation">
                            <a href="{{ route('admin.monthly-fees.list', ['year' => $y]) }}"
                               class="inline-block px-4 py-2 rounded-t-lg border-b-2 {{ $year == $y ? 'bg-indigo-50 border-indigo-600 text-indigo-700 font-bold' : 'hover:bg-gray-50 border-transparent hover:text-gray-600 text-gray-500' }}">
                                {{ $y }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('admin.monthly-fees.list') }}" class="flex flex-wrap gap-4 items-end">
                        <input type="hidden" name="year" value="{{ $year }}">

                        <div class="w-full sm:w-auto">
                            <x-input-label for="filter_month" value="Mês" />
                            <select name="filter_month" id="filter_month" class="mt-1 block w-full sm:w-32 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                <option value="">Todos</option>
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ request('filter_month') == $m ? 'selected' : '' }}>
                                        {{ Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-full sm:w-auto">
                            <x-input-label for="filter_player" value="Jogador" />
                            <select name="filter_player" id="filter_player" class="mt-1 block w-full sm:w-48 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                <option value="">Todos</option>
                                @foreach($players as $player)
                                    <option value="{{ $player->id }}" {{ request('filter_player') == $player->id ? 'selected' : '' }}>
                                        {{ $player->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-full sm:w-auto">
                            <x-input-label for="filter_paid" value="Status" />
                            <select name="filter_paid" id="filter_paid" class="mt-1 block w-full sm:w-32 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                <option value="">Todos</option>
                                <option value="yes" {{ request('filter_paid') == 'yes' ? 'selected' : '' }}>Pago</option>
                                <option value="no" {{ request('filter_paid') == 'no' ? 'selected' : '' }}>Pendente</option>
                            </select>
                        </div>

                        <div class="w-full sm:w-auto">
                            <x-input-label for="filter_pix" value="Via Pix?" />
                            <select name="filter_pix" id="filter_pix" class="mt-1 block w-full sm:w-32 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                <option value="">Todos</option>
                                <option value="yes" {{ request('filter_pix') == 'yes' ? 'selected' : '' }}>Sim (Pix)</option>
                                <option value="no" {{ request('filter_pix') == 'no' ? 'selected' : '' }}>Não</option>
                            </select>
                        </div>

                        <div class="w-full sm:w-auto">
                            <!-- Invisible label to align button with inputs -->
                            <span class="block text-sm font-medium text-transparent mb-1">Filtrar</span>
                             <x-primary-button>
                                Filtrar
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mês</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ route('admin.monthly-fees.index', array_merge(request()->query(), ['sort' => 'player_name', 'direction' => $sort == 'player_name' && $direction == 'asc' ? 'desc' : 'asc'])) }}" class="group flex items-center">
                                            Jogador
                                            @if($sort == 'player_name')
                                                <span class="ml-1">{{ $direction == 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ route('admin.monthly-fees.index', array_merge(request()->query(), ['sort' => 'paid_status', 'direction' => $sort == 'paid_status' && $direction == 'asc' ? 'desc' : 'asc'])) }}" class="group flex items-center justify-center">
                                            Pago?
                                            @if($sort == 'paid_status')
                                                <span class="ml-1">{{ $direction == 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pix?</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Pagamento</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($records as $record)
                                <tr id="row-{{ $record->id }}" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-700">
                                        {{ $record->due_date->translatedFormat('F') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $record->player->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        R$ {{ number_format($record->amount, 2, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <input type="checkbox"
                                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 h-5 w-5 cursor-pointer"
                                               {{ $record->paid_date ? 'checked' : '' }}
                                               onchange="updateRecord({{ $record->id }}, 'paid', this.checked)">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <input type="checkbox"
                                               class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500 h-5 w-5 cursor-pointer"
                                               {{ $record->payment_method === 'pix' ? 'checked' : '' }}
                                               onchange="updateRecord({{ $record->id }}, 'pix', this.checked)">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <input type="date"
                                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                               value="{{ $record->paid_date ? $record->paid_date->format('Y-m-d') : '' }}"
                                               onchange="updateRecord({{ $record->id }}, 'paid_date', this.value)">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <button onclick="deleteRecord({{ $record->id }})" class="text-red-600 hover:text-red-900 focus:outline-none" title="Excluir Mensalidade">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                        Nenhuma mensalidade lançada para {{ $year }}.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Generate Modal -->
    <x-modal name="generate-modal" :show="false" focusable>
        <form method="post" action="{{ route('admin.monthly-fees.generate') }}" class="p-6">
            @csrf
            <input type="hidden" name="team_id" value="{{ $team->id ?? '' }}">

            <h2 class="text-lg font-medium text-gray-900 mb-4">Gerar Mensalidades</h2>

            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                <p class="text-sm text-blue-700">
                    O valor será de <strong>R$ {{ number_format($team->monthly_fee ?? 0, 2, ',', '.') }}</strong>.
                </p>
            </div>

            <div class="mt-4">
                <x-input-label for="year" value="Ano de Referência" />
                <x-text-input id="year" name="year" type="number" min="2020" max="2099" class="mt-1 block w-full" value="{{ date('Y') }}" required />
            </div>

            <div class="mt-4">
                <span class="block font-medium text-sm text-gray-700 mb-2">Gerar para status:</span>
                <div class="space-y-2">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="statuses[]" value="active" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Ativo</span>
                    </label>
                    <label class="inline-flex items-center ml-4">
                        <input type="checkbox" name="statuses[]" value="injured" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Lesionado</span>
                    </label>
                    <label class="inline-flex items-center ml-4">
                        <input type="checkbox" name="statuses[]" value="inactive" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Inativo</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                <x-primary-button class="ml-3">Gerar Agora</x-primary-button>
            </div>
        </form>
    </x-modal>

    <!-- AJAX Script -->
    <script>
    function updateRecord(id, field, value) {
        const url = `/admin/monthly-fees/${id}`;
        const data = {
            _token: '{{ csrf_token() }}',
            _method: 'PUT'
        };
        data[field] = value;

        fetch(url, {
            method: 'POST', // Method spoofing above
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Determine row highlight based on paid status
                const row = document.getElementById(`row-${id}`);
                const dateInput = row.querySelector('input[type="date"]');

                if (field === 'paid' && value === true) {
                     // Check if date is empty, if so, fill today
                     if (!dateInput.value) {
                         const today = new Date().toISOString().split('T')[0];
                         dateInput.value = today;
                     }
                     row.classList.add('bg-green-50');
                } else if (field === 'paid' && value === false) {
                     dateInput.value = '';
                     row.classList.remove('bg-green-50');
                }

                console.log('Saved');
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function deleteRecord(id) {
        if (!confirm('Tem certeza que deseja apagar este registro de mensalidade?')) return;

        const url = `/admin/monthly-fees/${id}`;
        const data = {
            _token: '{{ csrf_token() }}',
            _method: 'DELETE'
        };

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const row = document.getElementById(`row-${id}`);
                row.remove();
                console.log('Deleted');
            } else {
                alert('Erro ao excluir');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro ao processar exclusão');
        });
    }
    </script>

</x-app-layout>
