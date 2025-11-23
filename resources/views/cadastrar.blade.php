<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Cadastro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form action="/cadastrar" method="post">
                        @csrf 

                        <!-- Nome Comum -->
                        <div>
                            <x-input-label for="nome_comum" :value="__('Nome Comum')" />
                            <x-text-input id="nome_comum" class="block mt-1 w-full" type="text" name="nome_comum" :value="old('nome_comum')" autofocus />
                            <x-input-error :messages="$errors->get('nome_comum')" class="mt-2" />
                        </div>

                        <!-- Nome Científico -->
                        <div class="mt-4">
                            <x-input-label for="nome_cientifico" :value="__('Nome Científico')" />
                            <x-text-input id="nome_cientifico" class="block mt-1 w-full" type="text" name="nome_cientifico" :value="old('nome_cientifico')" />
                            <x-input-error :messages="$errors->get('nome_cientifico')" class="mt-2" />
                        </div>

                        <!-- Expectativa de Vida -->
                        <div class="mt-4">
                            <x-input-label for="expectativa_vida" :value="__('Expectativa de Vida (anos)')" />
                            <x-text-input id="expectativa_vida" class="block mt-1 w-full" type="number" name="expectativa_vida" :value="old('expectativa_vida')"  />
                            <x-input-error :messages="$errors->get('expectativa_vida')" class="mt-2" />
                        </div>

                        <!-- Peso Médio -->
                        <div class="mt-4">
                            <x-input-label for="peso_medio" :value="__('Peso Médio (kg)')" />
                            <x-text-input id="peso_medio" class="block mt-1 w-full" type="number" step="0.01" name="peso_medio" :value="old('peso_medio')"  />
                            <x-input-error :messages="$errors->get('peso_medio')" class="mt-2" />
                        </div>

                        <!-- Doméstico -->
                        <div class="mt-4">
                            <x-input-label for="domestico" :value="__('Doméstico?')" />
                            <select id="domestico" name="domestico" class="block mt-1 w-full dark:bg-gray-800">
                                <option value="0">Não</option>
                                <option value="1">Sim</option>
                            </select>
                            <x-input-error :messages="$errors->get('domestico')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('Cadastrar') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
