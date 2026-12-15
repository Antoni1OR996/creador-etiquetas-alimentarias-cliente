<x-layout>
    <x-slot:title>Edita l'etiqueta</x-slot:title>

    <h1 class="font-serif text-4xl">Edita l'etiqueta</h1>

    <x-label-form
        :action="route('panel.labels.update', ['label' => $label])"
        method="PUT"
        :label="$label"
        :categories="$categories"
        submit="Guarda els canvis" />
</x-layout>