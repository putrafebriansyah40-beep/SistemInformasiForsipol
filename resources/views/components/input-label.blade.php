@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-ink-800']) }}>
    {{ $value ?? $slot }}
</label>
