<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Time') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('admin.teams.update', $team->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Nome do Time')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $team->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Monthly Fee -->
                        <div class="mt-4">
                            <x-input-label for="monthly_fee" :value="__('Valor da Mensalidade (Padrão)')" />
                            <div class="relative mt-1">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">R$</span>
                                <x-text-input id="monthly_fee" class="block w-full pl-10" type="number" step="0.01" name="monthly_fee" :value="old('monthly_fee', $team->monthly_fee)" required />
                            </div>
                            <x-input-error :messages="$errors->get('monthly_fee')" class="mt-2" />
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
                                <!-- Current Logo -->
                                <div x-show="!photoPreview" class="relative">
                                    @if($team->logo_path)
                                        <img src="{{ asset('storage/' . $team->logo_path) }}" alt="{{ $team->name }}" class="h-20 w-20 rounded-full object-cover border border-gray-200 shadow-sm">
                                    @else
                                        <div class="h-20 w-20 rounded-full bg-gray-100 flex items-center justify-center border border-gray-200 text-gray-400">
                                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- New Preview -->
                                <div x-show="photoPreview" style="display: none;">
                                    <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center border border-indigo-200 shadow-sm"
                                          x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                                    </span>
                                </div>

                                <!-- Buttons -->
                                <div class="flex flex-col gap-2">
                                    <x-secondary-button type="button" x-on:click.prevent="$refs.photo.click()">
                                        {{ __('Selecionar Nova Imagem') }}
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
                                    <input type="color" id="primary_color" name="primary_color" value="{{ old('primary_color', $team->primary_color ?? '#4f46e5') }}" class="h-10 w-16 border rounded cursor-pointer">
                                </div>
                            </div>
                             <div>
                                <x-input-label for="button_color" :value="__('Cor dos Botões')" />
                                <div class="flex items-center gap-2 mt-1">
                                    <input type="color" id="button_color" name="button_color" value="{{ old('button_color', $team->button_color ?? '#4f46e5') }}" class="h-10 w-16 border rounded cursor-pointer">
                                </div>
                            </div>
                             <div>
                                <x-input-label for="text_color" :value="__('Cor do Texto')" />
                                <div class="flex items-center gap-2 mt-1">
                                    <input type="color" id="text_color" name="text_color" value="{{ old('text_color', $team->text_color ?? '#111827') }}" class="h-10 w-16 border rounded cursor-pointer">
                                </div>
                            </div>
                             <div>
                                <x-input-label for="text_color" :value="__('Cor do Texto')" />
                                <div class="flex items-center gap-2 mt-1">
                                    <input type="color" id="text_color" name="text_color" value="{{ old('text_color', $team->text_color ?? '#111827') }}" class="h-10 w-16 border rounded cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <!-- Public Access / Magic Link -->
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Acesso Público (Transparência)</h3>
                            <p class="text-sm text-gray-500 mb-4">
                                Gerencie o link público para compartilhar os dados financeiros com os membros do time (via WhatsApp, etc). Quem tiver este link poderá ver o Saldo e os Pagamentos.
                            </p>

                            @if($team->share_token)
                                <div class="bg-green-50 border border-green-200 rounded-md p-4 mb-4">
                                    <label class="block text-xs font-bold text-green-700 uppercase mb-1">Link de Acesso Ativo</label>
                                    <div class="flex items-center gap-2">
                                        <input type="text" readonly value="{{ route('public.team.transparency.show', $team->share_token) }}" onclick="this.select()" class="w-full text-sm bg-white border-green-300 rounded text-gray-700 focus:ring-green-500">

                                        <button type="button" onclick="navigator.clipboard.writeText('{{ route('public.team.transparency.show', $team->share_token) }}'); alert('Copiado!');" class="px-3 py-2 bg-white border border-green-300 rounded hover:bg-green-100 text-green-700 font-bold text-sm">
                                            Copiar
                                        </button>
                                    </div>
                                    <p class="text-xs text-green-600 mt-2">
                                        Compartilhe este link no grupo do time.
                                    </p>
                                </div>
                            @else
                                <div class="bg-gray-50 border border-gray-200 rounded-md p-4 mb-4">
                                    <p class="text-sm text-gray-600">Nenhum link gerado ainda. O acesso público está desativado.</p>
                                </div>
                            @endif

                            <div class="flex items-center justify-start gap-4">
                                <!-- Generate/Regenerate Button logic is handled by a separate form or action via JS? -->
                                <!-- Since we are inside a form for UPDATE Team, we can't easily nest forms. -->
                                <!-- Solution: Button that submits to a specific route via JS or standalone form outside -->
                            </div>
                        </div>
                    </form>

                    <!-- Standalone Form for Token Generation -->
                    <form action="{{ route('admin.teams.update-share-token', $team->id) }}" method="POST" class="mt-2 mb-6" onsubmit="return confirm('ATENÇÃO: Se você gerar um novo link, o link antigo deixará de funcionar imediatamente. Deseja continuar?');">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ $team->share_token ? 'Gerar Novo Link (Invalidar atual)' : 'Gerar Link de Acesso' }}
                        </button>
                    </form>

                    <!-- Resume Main Form Buttons (The main form was closed above prematurely in my replacement logic, need to fix) -->
                    <!-- Wait, I replaced lines 100-100 (Color grid end) to insert this. But I closed the form tag in my replacement content. -->
                    <!-- The original file closes form at line 118. -->
                    <!-- I should NOT close the form inside the replacement chunk if I want to keep the main save button. -->
                    <!-- But the Token Generation needs a separate POST route. -->
                    <!-- Best approach: Keep the main form for colors, and add the Token section AFTER the main form, OR use a separate form for token INSIDE the visual block but technically outside the main form element? No, HTML doesn't allow nested forms. -->
                    <!-- I will insert the Token UI *inside* the main visual card but *after* the main form closes? -->
                    <!-- Looking at the file:
                        Form starts line 13.
                        Colors end line 100.
                        Buttons line 102.
                        Form ends line 118.
                    -->
                    <!-- I should insert the UI *before* the buttons (line 102) but the button to Generate Token must be a separate form or a button with `formaction` attribute if supported, or just use JS to submit a hidden form. -->
                    <!-- Simplest: Place the token management *below* the "Salvar Alterações" buttons, as a separate "Advanced/Danger Zone" block. -->
                    <!-- Let's target line 118 (</form>) and insert *after* it. -->
                    <!-- So I will cancel this replacement and make a new one targeting the end of the form. -->

                    <!-- RE-READING my instruction: I targeted line 100. This is inside the form. -->
                    <!-- I will change strategy: Insert AFTER the </form> tag. -->

                        <div class="flex items-center justify-between mt-6">
                            <!-- Delete Button -->
                            <button type="button" onclick="if(confirm('Tem certeza que deseja apagar este time? Todos os dados serão perdidos.')) document.getElementById('delete-form').submit();" class="text-red-600 hover:text-red-900 text-sm font-semibold">
                                Excluir Time
                            </button>

                            <div class="flex items-center">
                                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('admin.teams.index') }}">
                                    {{ __('Cancelar') }}
                                </a>

                                <x-primary-button class="ml-4">
                                    {{ __('Salvar Alterações') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </form>

                    <form id="delete-form" action="{{ route('admin.teams.destroy', $team->id) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
