<x-layout>
    <x-slot:title>{{ $label['product'] }}</x-slot>

    <a href="{{ route('home') }}" class="text-ink/60 transition hover:text-brand">← Totes les etiquetes</a>

    <article class="mx-auto mt-10 max-w-2xl">
        <x-badge>{{ $label['category'] }}</x-badge>

        <h1 class="mt-6 font-serif text-5xl font-semibold tracking-tight text-ink sm:text-6xl">{{ $label['product'] }}</h1>

        @if ($label['variety'])
            <p class="mt-2 text-2xl text-ink/60">{{ $label['variety'] }}</p>
        @endif

        <div class="mt-8 h-1 w-16 rounded-full bg-accent"></div>

        <p class="mt-8 text-xl leading-relaxed text-ink/80">{{ $label['description'] }}</p>
        <p class="mt-10 text-ink/60">{{ $label['author'] }} · {{ $label['date'] }}</p>
    </article>
</x-layout>