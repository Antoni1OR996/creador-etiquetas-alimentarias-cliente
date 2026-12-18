<x-layout>
    <x-slot:title>Acció no autoritzada</x-slot>

    <div class="mx-auto max-w-xl py-12 text-center">
        <p class="font-serif text-8xl font-semibold tracking-tight text-brand">403</p>
        <div class="mx-auto mt-8 h-1 w-16 rounded-full bg-accent"></div>

        <h1 class="mt-8 font-serif text-4xl font-semibold tracking-tight text-ink">Acció no autoritzada</h1>
        <p class="mt-4 text-xl leading-relaxed text-ink/70">No tens permisos per realitzar aquesta acció.</p>

        <x-button :href="route('home')" class="mt-10">Torna a la portada</x-button>
    </div>
</x-layout>