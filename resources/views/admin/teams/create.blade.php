<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Novo Time') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('admin.teams.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Nome do Time')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Monthly Fee -->
                        <div class="mt-4">
                            <x-input-label for="monthly_fee" :value="__('Valor da Mensalidade (Padrão)')" />
                            <div class="relative mt-1">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">R$</span>
                                <x-text-input id="monthly_fee" class="block w-full pl-10" type="number" step="0.01" name="monthly_fee" :value="old('monthly_fee')" required />
                            </div>
                            <x-input-error :messages="$errors->get('monthly_fee')" class="mt-2" />
                            <p class="text-sm text-gray-500 mt-1">Este valor será usado como base para novas mensalidades.</p>
                        </div>

                        <!-- Logo Upload (Modern) -->
                        <div x-data="{ photoName: null, photoPreview: null }" class="mt-4">
                            <x-input-label for="logo" :value="__('Escudo do Time')" />

                            <!-- File Input (Hidden) -->
                            <input type="file" id="logo" class="hidden" x-ref="photo" name="logo" accept="image/*"
                                x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                                " />

                            <div class="mt-2 flex items-center gap-4">
                                <!-- Placeholder / Preview -->
                                <div class="relative">
                                    <!-- Default Placeholder -->
                                    <div x-show="!photoPreview" class="h-20 w-20 rounded-full bg-gray-100 flex items-center justify-center border border-gray-200 text-gray-400">
                                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>

                                    <!-- New Preview -->
                                    <div x-show="photoPreview" style="display: none;">
                                        <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center border border-indigo-200 shadow-sm"
                                              x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                                        </span>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="flex flex-col gap-2">
                                    <x-secondary-button type="button" x-on:click.prevent="$refs.photo.click()">
                                        {{ __('Selecionar Imagem') }}
                                    </x-secondary-button>

                                    <p x-show="photoName" x-text="photoName" class="text-sm text-gray-500 truncate max-w-xs"></p>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                        </div>

                        <!-- Colors -->
                        <div class="mt-6 grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="primary_color" :value="__('Cor Principal (Topo)')" />
                                <div class="flex items-center gap-2 mt-1">
                                    <input type="color" id="primary_color" name="primary_color" value="{{ old('primary_color', '#4f46e5') }}" class="h-10 w-16 border rounded cursor-pointer">
                                    <x-text-input type="text" class="w-24" value="#4f46e5" readonly />
                                </div>
                            </div>
                             <div>
                                <x-input-label for="button_color" :value="__('Cor dos Botões')" />
                                <div class="flex items-center gap-2 mt-1">
                                    <input type="color" id="button_color" name="button_color" value="{{ old('button_color', '#4f46e5') }}" class="h-10 w-16 border rounded cursor-pointer">
                                </div>
                            </div>
                             <div>
                                <x-input-label for="text_color" :value="__('Cor do Texto')" />
                                <div class="flex items-center gap-2 mt-1">
                                    <input type="color" id="text_color" name="text_color" value="{{ old('text_color', '#111827') }}" class="h-10 w-16 border rounded cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('admin.teams.index') }}">
                                {{ __('Cancelar') }}
                            </a>

                            <x-primary-button class="ml-4">
                                {{ __('Criar Time') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
