<x-layout>
    <x-slot:title>Nova etiqueta</x-slot:title>

    <h1 class="font-serif text-4xl">Nova etiqueta</h1>

    <form method="POST" action="{{ route('panel.labels.store') }}" class="mt-10 grid gap-6 sm:grid-cols-2">
        @csrf

        <div class="sm:col-span-2">
            <label for="category_id" class="mb-2 block text-sm font-medium">Categoria</label>
            <select id="category_id" name="category_id" class="w-full rounded-2xl border border-ink/10 bg-white px-4 py-3">
                <option value="">Tria una categoria…</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <x-input label="Producte" name="product" />
        <x-input label="Varietat" name="variety" />
        <x-input label="Pes net (g)" name="net_weight_g" type="number" />
        <x-input label="Calibre" name="caliber" />
        <x-input label="Origen" name="origin" />
        <x-input label="Lot" name="batch" />
        <x-input label="Envasador" name="packer" />
        <x-input label="Codi de producte" name="product_code" />
        <x-input label="Codi de barres" name="barcode" inputmode="numeric" />
        <x-input label="Data d'envasat" name="packaged_at" type="date" />

        <div class="sm:col-span-2">
            <label for="description" class="mb-2 block text-sm font-medium">Descripció</label>
            <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border border-ink/10 bg-white px-4 py-3"></textarea>
        </div>

        <div class="flex items-center gap-4 sm:col-span-2">
            <x-button type="submit">Guarda l'etiqueta</x-button>
            <a href="{{ route('panel.labels.index') }}" class="text-sm underline">Cancel·la</a>
        </div>
    </form>
</x-layout>