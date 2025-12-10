<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Resumo Anual - {{ $team->name }}
            </h2>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.monthly-fees.list') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    Lista
                </a>
                <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150 ml-3"
                        style="background-color: #4f46e5; color: white;"
                        x-data="{ state: false }"
                        @toggle-edit-state.window="state = $event.detail"
                        @click="$dispatch('toggle-manual-edit'); state = !state"
                        :style="state ? 'background-color: #dc2626;' : 'background-color: #4f46e5;'"
                        x-text="state ? 'Desabilitar Edição' : 'Habilitar Edição'">
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12"
         x-data="{
            editing: false,
            modalOpen: false,
            currentPay: {
                playerId: null,
                month: null,
                year: '{{ $year }}',
                playerName: '',
                monthName: '',
                amount: 0,
                isPix: false,
                isPaid: false,
                date: ''
            },
            openPayModal(playerId, month, playerName, monthName, amount, isPaid, isPix) {
                // Removed editing check to allow quick access
                this.currentPay.playerId = playerId;
                this.currentPay.month = month;
                this.currentPay.playerName = playerName;
                this.currentPay.monthName = monthName;
                this.currentPay.amount = amount;
                this.currentPay.date = new Date().toISOString().split('T')[0];
                this.currentPay.isPaid = isPaid;
                this.currentPay.isPix = isPix;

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
                        amount: this.currentPay.amount,
                        paid: this.currentPay.isPaid,
                        pix: this.currentPay.isPix,
                        paid_date: this.currentPay.date
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.modalOpen = false;
                        location.reload();
                    }
                });
            }
        }"
        @toggle-manual-edit.window="editing = !editing; $dispatch('toggle-edit-state', editing)">

        <div class="max-w-full mx-auto sm:px-6 lg:px-8 flex flex-col items-center">

            <!-- Toolbar & Tabs -->
            <!-- Tabs -->
            <div class="w-full mb-4 border-b border-gray-200">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center justify-center" role="tablist">
                    @foreach($years as $y)
                        <li class="me-2" role="presentation">
                            <a href="{{ route('admin.monthly-fees.index', ['year' => $y]) }}"
                               class="inline-block px-4 py-2 rounded-t-lg border-b-2 {{ $year == $y ? 'bg-indigo-50 border-indigo-600 text-indigo-700 font-bold' : 'hover:bg-gray-50 border-transparent hover:text-gray-600 text-gray-500' }}">
                                {{ $y }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"> <!-- Removed w-full to restore centering -->
                <div class="p-6 text-gray-900 overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider sticky left-0 bg-gray-100 z-10 border-r shadow-sm">
                                    Jogador
                                </th>
                                @foreach(range(1,12) as $m)
                                    <th class="px-2 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-16">
                                        {{ substr(Carbon\Carbon::create()->month($m)->translatedFormat('F'), 0, 3) }}
                                    </th>
                                @endforeach
                                <th class="px-3 py-3 text-center text-xs font-bold text-green-700 uppercase tracking-wider border-l bg-green-50">
                                    Total Pago
                                </th>
                                <th class="px-3 py-3 text-center text-xs font-bold text-red-700 uppercase tracking-wider border-l bg-red-50">
                                    Em Aberto
                                </th>
                                <th class="px-3 py-3 text-center text-xs font-bold text-orange-800 uppercase tracking-wider border-l bg-orange-100">
                                    Em Atraso
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($players as $player)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 whitespace-nowrap text-sm font-bold text-gray-800 sticky left-0 bg-white border-r shadow-sm">
                                    {{ $player->name }}
                                </td>
                                @foreach(range(1,12) as $m)
                                    @php
                                        $record = $matrix[$player->id][$m] ?? null;
                                        $isPaid = $record && $record->paid_date;
                                        $amount = $record ? $record->amount : ($team->monthly_fee ?? 0);
                                        $tooltip = "R$ " . number_format($amount, 2, ',', '.');

                                        $isOverdue = false;
                                        $currentYear = (int) date('Y');
                                        $currentMonth = (int) date('m');

                                        // Overdue Logic (Matches Controller)
                                        if ($year < $currentYear) {
                                            $isOverdue = true;
                                        } elseif ($year == $currentYear && $m < $currentMonth) {
                                            $isOverdue = true;
                                        }

                                        if($isPaid) $tooltip .= " (Pago)";
                                        elseif($isOverdue) $tooltip .= " (Atrasado)";
                                        else $tooltip .= " (Em Aberto)";
                                    @endphp
                                    <td class="px-1 py-1 text-center border-l cursor-pointer hover:bg-gray-100 transition relative group"
                                        @click="openPayModal({{ $player->id }}, {{ $m }}, '{{ addslashes($player->name) }}', '{{ Carbon\Carbon::create()->month($m)->translatedFormat('F') }}', {{ $amount }}, {{ $isPaid ? 'true' : 'false' }}, {{ ($record && $record->payment_method === 'pix') ? 'true' : 'false' }})"
                                    >
                                        <div class="flex flex-col justify-center items-center h-full min-h-[40px]" title="{{ $tooltip }}">
                                            @if($isPaid)
                                                @if($record->payment_method === 'pix')
                                                    <!-- Blue Check (Pix) -->
                                                    <div>
                                                        <svg class="w-6 h-6 mx-auto" style="color: #3b82f6;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </div>
                                                @else
                                                    <!-- Green Check (Money) -->
                                                    <div>
                                                        <svg class="w-6 h-6 mx-auto" style="color: #22c55e;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </div>
                                                @endif
                                            @else
                                                <div x-show="!editing">
                                                     @if($isOverdue)
                                                        @if($record)
                                                            <!-- Red X (Overdue) -->
                                                            <svg class="w-6 h-6 mx-auto" style="color: #fca5a5;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        @else
                                                            <!-- Empty/Dash (No record, but overdue? Typically means we missed generating it. Let's show dash to be safe or X if strictly enforced. But normally if no record exists, it's not "late" in system terms yet. But user wants visual for 'open months'.
                                                            If no record exists, it's technically "Empty".
                                                            However, user asked: "manter o icone vermelho para pagamentos em atraso" and "icone cinza de um traço para meses em aberto".
                                                            If I strictly follow "record exists" check:
                                                            If record exists & !paid & overdue -> Red X.
                                                            If record exists & !paid & !overdue -> Gray Dash.
                                                            If !record -> Dash (Empty).
                                                            -->
                                                            <span class="text-gray-200 text-xs">-</span>
                                                        @endif
                                                     @else
                                                        <!-- Open (Future/Current) - Gray Dash -->
                                                        <!-- Use a SVG for a nice Dash/Minus -->
                                                        <svg class="w-6 h-6 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                                     @endif
                                                </div>
                                                <div x-show="editing" class="h-5 w-5 border border-gray-300 rounded bg-white border-blue-400 mx-auto"></div>
                                            @endif
                                        </div>
                                    </td>
                                @endforeach
                                <td class="px-3 py-2 text-center text-xs font-bold text-green-700 bg-green-50 border-l">
                                    R$ {{ number_format($playerTotals[$player->id]['paid'], 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-2 text-center text-xs font-bold text-red-700 bg-red-50 border-l">
                                    R$ {{ number_format($playerTotals[$player->id]['open'], 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-2 text-center text-xs font-bold text-orange-800 bg-orange-100 border-l">
                                    R$ {{ number_format($playerTotals[$player->id]['overdue'], 2, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-100 font-bold border-t-2 border-gray-300">
                            <tr>
                                <td class="px-3 py-3 text-right text-gray-800 uppercase sticky left-0 bg-gray-100 border-r shadow-sm">
                                    TOTAIS
                                </td>
                                <td colspan="12" class="px-2 py-3 text-center text-xs text-gray-500">
                                    <!-- Optional: Monthly totals could go here if calculated -->
                                </td>
                                <td class="px-3 py-3 text-center text-sm text-green-800 bg-green-100 border-l">
                                    R$ {{ number_format($grandTotal['paid'], 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-3 text-center text-sm text-red-800 bg-red-100 border-l">
                                    R$ {{ number_format($grandTotal['open'], 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-3 text-center text-sm text-orange-900 bg-orange-200 border-l">
                                    R$ {{ number_format($grandTotal['overdue'], 2, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>

                </div>
            </div>
        </div>

        <!-- Pay Modal -->
        <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">

                <div x-show="modalOpen" class="fixed inset-0 transition-opacity" @click="modalOpen = false">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-bold text-gray-900 mb-6" id="modal-title">
                                    Receber Mensalidade
                                </h3>

                                <div class="mb-6 bg-gray-50 p-4 rounded-lg flex justify-between items-center text-sm text-gray-700 border border-gray-100">
                                    <div class="text-left">
                                        <span class="block text-xs text-gray-500 uppercase font-semibold">Jogador</span>
                                        <span class="font-bold text-base" x-text="currentPay.playerName"></span>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-xs text-gray-500 uppercase font-semibold">Referência</span>
                                        <span class="font-bold text-base" x-text="currentPay.monthName"></span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-4">
                                     <div>
                                        <label class="block text-sm font-bold mb-1 text-gray-700">Valor (R$)</label>
                                        <input type="number" step="0.01" x-model="currentPay.amount" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2">
                                    </div>

                                    <div class="flex flex-row gap-4 items-end">
                                        <div class="flex flex-col pb-1">
                                             <label class="block text-sm font-bold mb-2 text-gray-700">Pago?</label>
                                             <div class="h-10 flex items-center">
                                                <input type="checkbox" x-model="currentPay.isPaid" class="w-5 h-5 text-green-600 rounded border-gray-300 focus:ring-green-500">
                                             </div>
                                        </div>
                                        <div class="flex-grow" x-show="currentPay.isPaid">
                                            <label class="block text-sm font-bold mb-1 text-gray-700">Data Pagamento</label>
                                            <input type="date" x-model="currentPay.date" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2">
                                        </div>
                                        <div class="flex flex-col pb-1" x-show="currentPay.isPaid">
                                             <label class="block text-sm font-bold mb-2 text-gray-700">Via Pix?</label>
                                             <div class="h-10 flex items-center">
                                                <input type="checkbox" x-model="currentPay.isPix" class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                             </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2"></div>

                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-row gap-4">
                        <button type="button" @click="submitPay()" class="flex-1 w-full inline-flex justify-center items-center rounded-md border border-transparent shadow-sm px-4 py-2 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm h-10" style="background-color: #4f46e5;">
                            Confirmar
                        </button>
                        <button type="button" @click="modalOpen = false" class="flex-1 w-full inline-flex justify-center items-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm h-10">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</x-app-layout>
