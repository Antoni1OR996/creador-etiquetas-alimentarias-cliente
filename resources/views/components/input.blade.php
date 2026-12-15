@props(['label', 'name', 'type' => 'text', 'value' => null])

<div>
    <label for="{{ $name }}" class="block text-sm font-semibold text-ink">{{ $label }}</label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge(['class' => 'mt-2 block w-full rounded-xl border border-ink/20 bg-white px-4 py-3 text-lg text-ink placeholder:text-ink/40 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20']) }}>

    @error($name)
    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>