<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Jogadores - {{ $team->name ?? 'Time' }}
            </h2>
            <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'create-player-modal')">
                Novo Jogador
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telefone</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entrada</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($players as $player)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $player->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $player->phone }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ $player->status == 'active' ? 'bg-green-100 text-green-800' :
                                               ($player->status == 'injured' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                            {{ ucfirst($player->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $player->start_date ? $player->start_date->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-indigo-600 hover:text-indigo-900 mr-3"
                                                x-data=""
                                                x-on:click.prevent="$dispatch('open-modal', 'edit-player-{{ $player->id }}')">
                                            Editar
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Nenhum jogador cadastrado.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Create Modal -->
    <x-modal name="create-player-modal" :show="false" focusable>
        <form method="post" action="{{ route('admin.players.store') }}" class="p-6">
            @csrf
            <input type="hidden" name="team_id" value="{{ $team->id }}">

            <h2 class="text-lg font-medium text-gray-900">
                Novo Jogador
            </h2>

            <div class="mt-6">
                <x-input-label for="name" value="Nome" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
            </div>

            <div class="mt-4">
                <x-input-label for="phone" value="Telefone" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" />
            </div>

            <div class="mt-4">
                <x-input-label for="status" value="Status" />
                <select name="status" id="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="active">Ativo</option>
                    <option value="injured">Lesionado</option>
                    <option value="inactive">Inativo</option>
                </select>
            </div>

            <div class="mt-4">
                <x-input-label for="start_date" value="Data Entrada" />
                <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" value="{{ date('Y-m-d') }}" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancelar
                </x-secondary-button>

                <x-primary-button class="ml-3">
                    Salvar
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Modals Loop -->
    @foreach($players as $player)
    <x-modal name="edit-player-{{ $player->id }}" :show="false" focusable>
        <form method="post" action="{{ route('admin.players.update', $player) }}" class="p-6">
            @csrf
            @method('PUT')

            <h2 class="text-lg font-medium text-gray-900">
                Editar {{ $player->name }}
            </h2>

            <div class="mt-6">
                <x-input-label for="e_name{{$player->id}}" value="Nome" />
                <x-text-input id="e_name{{$player->id}}" name="name" type="text" class="mt-1 block w-full" value="{{ $player->name }}" required />
            </div>

            <div class="mt-4">
                <x-input-label for="e_phone{{$player->id}}" value="Telefone" />
                <x-text-input id="e_phone{{$player->id}}" name="phone" type="text" class="mt-1 block w-full" value="{{ $player->phone }}" />
            </div>

            <div class="mt-4">
                <x-input-label for="e_status{{$player->id}}" value="Status" />
                <select name="status" id="e_status{{$player->id}}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="active" {{ $player->status == 'active' ? 'selected' : '' }}>Ativo</option>
                    <option value="injured" {{ $player->status == 'injured' ? 'selected' : '' }}>Lesionado</option>
                    <option value="inactive" {{ $player->status == 'inactive' ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>

            <div class="mt-4">
                <x-input-label for="e_start_date{{$player->id}}" value="Data Entrada" />
                <x-text-input id="e_start_date{{$player->id}}" name="start_date" type="date" class="mt-1 block w-full" value="{{ $player->start_date ? $player->start_date->format('Y-m-d') : '' }}" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancelar
                </x-secondary-button>

                <x-primary-button class="ml-3">
                    Atualizar
                </x-primary-button>
            </div>
        </form>
    </x-modal>
    @endforeach

</x-app-layout>
