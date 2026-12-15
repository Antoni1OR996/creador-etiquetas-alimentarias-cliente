@props(['label', 'name'])

<div>
    <label for="{{ $name }}" class="block text-sm font-semibold text-ink">{{ $label }}</label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'mt-2 block w-full rounded-xl border border-ink/20 bg-white px-4 py-3 text-lg text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20']) }}>
        {{ $slot }}
    </select>

    @error($name)
    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>