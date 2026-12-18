<x-layout>
    <x-slot:title>Etiquetes publicades</x-slot>
        <x-flash />

        <h1 class="font-serif text-5xl font-semibold tracking-tight text-ink sm:text-6xl">Etiquetes</h1>
        <div class="mt-6 h-1 w-16 rounded-full bg-accent"></div>
        <p class="mt-6 max-w-xl text-xl leading-relaxed text-ink/70">Les últimes etiquetes publicades.</p>

        @auth
        <x-button :href="route('panel.labels.create')" class="mt-8">Crea la teua etiqueta</x-button>
        @else
        <x-button :href="route('register')" class="mt-8">Crea la teua etiqueta</x-button>
        @endauth

        <form method="GET" action="{{ route('home') }}" class="mt-14 flex flex-wrap items-end gap-4">
            <x-select label="Filtra per categoria" name="category">
                <option value="">Totes les categories</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId==$category->id)>{{ $category->name }}</option>
                @endforeach
            </x-select>

            <x-button type="submit">Filtra</x-button>

            @if ($categoryId)
            <a href="{{ route('home') }}" class="pb-3 text-sm underline">Neteja el filtre</a>
            @endif
        </form>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($labels as $label)
            <x-label-card :label="$label" class="transition hover:border-brand">
                <x-slot:footer>
                    {{ $label->user->name }} · {{ $label->created_at->format('d/m/Y') }}
                    </x-slot>
            </x-label-card>
            @empty
            <p class="text-lg text-ink/60">
                {{ $categoryId ? 'No hi ha etiquetes en esta categoria.' : 'Encara no hi ha cap etiqueta publicada.' }}
            </p>
            @endforelse
        </div>
        <div class="mt-12">
            {{ $labels->links() }}
        </div>
</x-layout>