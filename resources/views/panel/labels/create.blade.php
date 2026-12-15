<x-layout>
    <x-slot:title>Nova etiqueta</x-slot:title>

    <h1 class="font-serif text-4xl">Nova etiqueta</h1>

    <x-label-form :action="route('panel.labels.store')" :categories="$categories" submit="Guarda l'etiqueta" />
</x-layout>