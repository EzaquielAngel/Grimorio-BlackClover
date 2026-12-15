<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Meus Feitiços</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <form method="POST" action="{{ route('spells.store') }}" class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                @csrf
                <x-text-input name="title" class="block w-full" placeholder="Novo feitiço..." required />
                <x-input-error :messages="$errors->get('title')" />
                <x-primary-button>Lançar feitiço</x-primary-button>
            </form>

            <div class="bg-white shadow sm:rounded-lg divide-y">
                @forelse ($spells as $spell)
                    <div class="p-4 flex items-center justify-between">
                        <span class="{{ $spell->completed ? 'line-through text-gray-400' : '' }}">
                            {{ $spell->title }}
                        </span>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('spells.update', $spell) }}">
                                @csrf @method('PATCH')
                                <x-secondary-button type="submit">
                                    {{ $spell->completed ? 'Reabrir' : 'Concluir' }}
                                </x-secondary-button>
                            </form>
                            <form method="POST" action="{{ route('spells.destroy', $spell) }}">
                                @csrf @method('DELETE')
                                <x-danger-button>Excluir</x-danger-button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-4 text-gray-500">Nenhum feitiço ainda.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>