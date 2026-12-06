@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-[#1C1917]']) }}>
    {{ $value ?? $slot }}
</label>
