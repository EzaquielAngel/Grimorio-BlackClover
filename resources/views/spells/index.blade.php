<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <x-clover-logo class="h-9 w-9 grimoire-clover" />
            <h2 class="grimoire-title">Grimório de {{ auth()->user()->name }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="grimoire-book">
                <h3 class="grimoire-page-title">✦ Feitiços ✦</h3>

                <form method="POST" action="{{ route('spells.store') }}" class="space-y-3 mb-6">
                    @csrf
                    <x-text-input name="title" class="block w-full" placeholder="Escreva um novo feitiço..." required />
                    <x-input-error :messages="$errors->get('title')" />
                    <x-primary-button>Lançar feitiço</x-primary-button>
                </form>

                <div>
                    @forelse ($spells as $spell)
                        <div class="spell-row">
                            <span class="{{ $spell->completed ? 'spell-done' : '' }}">
                                ✦ {{ $spell->title }}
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
                        <p class="text-center text-gray-500">As páginas ainda estão em branco...</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>