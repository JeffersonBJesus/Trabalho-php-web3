<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Cadastrar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("aqui cadastrar comidas") }}
                </div>
            </div>
        </div>
     <x-guest-layout>
    
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Cadastrar Nova Receita') }}
    </div>

    @if (session('success'))
        <div class="font-medium text-sm text-green-600 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/cadastrar">
        @csrf
        
        <div>
            <x-input-label for="nome" :value="__('Nome da Receita')" />
            <x-text-input id="nome" class="block mt-1 w-full" type="text" name="nome" :value="old('nome')" required autofocus />
            <x-input-error :messages="$errors->get('nome')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="ingredientes" :value="__('Ingredientes')" />
            <textarea id="ingredientes" name="ingredientes" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>{{ old('ingredientes') }}</textarea>
            <x-input-error :messages="$errors->get('ingredientes')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="tempo_preparo_minutos" :value="__('Tempo de Preparo (minutos)')" />
            <x-text-input id="tempo_preparo_minutos" class="block mt-1 w-full" type="number" name="tempo_preparo_minutos" :value="old('tempo_preparo_minutos')" min="1" />
            <x-input-error :messages="$errors->get('tempo_preparo_minutos')" class="mt-2" />
        </div>
        
        <div class="mt-4">
            <x-input-label for="custo_estimado" :value="__('Custo Estimado (R$)')" />
            <x-text-input id="custo_estimado" class="block mt-1 w-full" type="number" name="custo_estimado" step="0.01" :value="old('custo_estimado')" min="0" />
            <x-input-error :messages="$errors->get('custo_estimado')" class="mt-2" />
        </div>
        
        <div class="mt-4">
            <label for="eh_vegetariana" class="inline-flex items-center">
                <input id="eh_vegetariana" type="checkbox" name="eh_vegetariana" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ old('eh_vegetariana') ? 'checked' : '' }}>
                <span class="ms-2 text-sm text-gray-600">{{ __('É Vegetariana?') }}</span>
            </label>
            <x-input-error :messages="$errors->get('eh_vegetariana')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Salvar Receita') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
    </div>
</x-app-layout>
