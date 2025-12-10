<x-app-layout>
    <div x-data="{
            editing: false,
            modalOpen: false,
            currentPay: {
                playerId: null,
                month: null,
                year: '{{ $year }}',
                playerName: '',
                monthName: '',
                isPix: false,
                date: ''
            },
            openPayModal(playerId, month, playerName, monthName) {
                if (!this.editing) return;

                this.currentPay.playerId = playerId;
                this.currentPay.month = month;
                this.currentPay.playerName = playerName;
                this.currentPay.monthName = monthName;
                this.currentPay.date = new Date().toISOString().split('T')[0];
                this.currentPay.isPix = false;

                this.modalOpen = true;
            },
            submitPay() {
                fetch('{{ route('admin.monthly-fees.pay') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        player_id: this.currentPay.playerId,
                        month: this.currentPay.month,
                        year: this.currentPay.year,
                        paid: true,
                        pix: this.currentPay.isPix,
                        paid_date: this.currentPay.date
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.modalOpen = false;
                        location.reload(); // Simple reload to update matrix state
                    }
                });
            }
        }">
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Resumo Anual - {{ $team->name }}
            </h2>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.monthly-fees.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <!-- List Icon SVG -->
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    Lista
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">

        <div class="max-w-full mx-auto sm:px-6 lg:px-8">

            <!-- Toolbar & Tabs -->
            <div class="mb-6 flex flex-col md:flex-row justify-between items-center bg-white p-4 shadow-sm rounded-lg">
                <!-- Tabs -->
                <ul class="flex flex-wrap text-sm font-medium text-center" role="tablist">
                    @foreach($years as $y)
                        <li class="me-2">
                            <a href="{{ route('admin.monthly-fees.summary', ['year' => $y]) }}"
                               class="inline-block px-4 py-2 rounded-lg {{ $year == $y ? 'bg-blue-100 text-blue-600' : 'hover:bg-gray-100 text-gray-600' }}">
                                {{ $y }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <!-- Controls -->
                <div class="mt-4 md:mt-0">
                    <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150"
                            :class="editing ? 'bg-red-600 hover:bg-red-500 focus:ring-red-500' : 'bg-blue-600 hover:bg-blue-500 focus:ring-blue-500'"
                            @click="editing = !editing"
                            x-text="editing ? 'Desabilitar Edição' : 'Habilitar Edição'">
                    </button>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider sticky left-0 bg-gray-100 z-10 border-r">
                                    Jogador
                                </th>
                                @foreach(range(1,12) as $m)
                                    <th class="px-2 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-16">
                                        {{ substr(Carbon\Carbon::create()->month($m)->translatedFormat('F'), 0, 3) }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($players as $player)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 whitespace-nowrap text-sm font-bold text-gray-800 sticky left-0 bg-white border-r">
                                    {{ $player->name }}
                                </td>
                                @foreach(range(1,12) as $m)
                                    @php
                                        $record = $matrix[$player->id][$m] ?? null;
                                        $isPaid = $record && $record->paid_date;
                                    @endphp
                                    <td class="px-1 py-2 text-center border-l cursor-pointer hover:bg-gray-100 transition"
                                        :class="{'bg-gray-50': !editing, 'cursor-not-allowed': !editing}"
                                        @click="openPayModal({{ $player->id }}, {{ $m }}, '{{ addslashes($player->name) }}', '{{ Carbon\Carbon::create()->month($m)->translatedFormat('F') }}')"
                                    >
                                        <div class="flex justify-center items-center h-full">
                                            @if($isPaid)
                                                @if($record->payment_method === 'pix')
                                                    <!-- Blue Check (Pix) -->
                                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                @else
                                                    <!-- Green Check (Money) -->
                                                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                @endif
                                            @else
                                                <div x-show="!editing">
                                                    <!-- Red X -->
                                                    <svg class="w-6 h-6 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </div>
                                                <div x-show="editing" class="h-5 w-5 border border-gray-300 rounded bg-white border-blue-400">
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <!-- Pay Modal -->
        <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="modalOpen" class="fixed inset-0 transition-opacity" @click="modalOpen = false">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Receber Mensalidade
                                </h3>
                                <div class="mt-2 text-sm text-gray-500 mb-4">
                                    Jogador: <span class="font-bold" x-text="currentPay.playerName"></span><br>
                                    Mês: <span class="font-bold" x-text="currentPay.monthName"></span>
                                </div>

                                <div class="mt-4">
                                    <label class="block text-sm font-bold mb-2">Foi Pix?</label>
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="currentPay.isPix" class="sr-only peer">
                                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                        <span class="ms-3 text-sm font-medium text-gray-900" x-text="currentPay.isPix ? 'Sim' : 'Não'"></span>
                                    </label>
                                </div>

                                <div class="mt-4">
                                    <label class="block text-sm font-bold mb-2">Data do Pagamento</label>
                                    <input type="date" x-model="currentPay.date" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" @click="submitPay()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Confirmar Pagamento
                        </button>
                        <button type="button" @click="modalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</x-app-layout>
