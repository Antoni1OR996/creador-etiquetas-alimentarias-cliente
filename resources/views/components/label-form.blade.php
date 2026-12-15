@props(['action', 'categories', 'submit', 'label' => null, 'method' => null])

<form method="POST" action="{{ $action }}" class="mt-10 grid gap-6 sm:grid-cols-2">
    @csrf
    @if ($method)
        @method($method)
    @endif

    <div class="sm:col-span-2">
        <x-select label="Categoria" name="category_id">
            <option value="">Tria una categoria…</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $label?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </x-select>
    </div>

    <x-input label="Producte" name="product" :value="$label?->product" />
    <x-input label="Varietat" name="variety" :value="$label?->variety" />
    <x-input label="Pes net (g)" name="net_weight_g" type="number" :value="$label?->net_weight_g" />
    <x-input label="Calibre" name="caliber" :value="$label?->caliber" />
    <x-input label="Origen" name="origin" :value="$label?->origin" />
    <x-input label="Lot" name="batch" :value="$label?->batch" />
    <x-input label="Envasador" name="packer" :value="$label?->packer" />
    <x-input label="Codi de producte" name="product_code" :value="$label?->product_code" />
    <x-input label="Codi de barres" name="barcode" inputmode="numeric" :value="$label?->barcode" />
    <x-input label="Data d'envasat" name="packaged_at" type="date" :value="$label?->packaged_at->format('Y-m-d')" />

    <div class="sm:col-span-2">
        <x-textarea label="Descripció" name="description" rows="4" :value="$label?->description" />
    </div>

    <div class="flex items-center gap-4 sm:col-span-2">
        <x-button type="submit">{{ $submit }}</x-button>
        <a href="{{ route('panel.labels.index') }}" class="text-sm underline">Cancel·la</a>
    </div>
</form>