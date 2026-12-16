@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-mono text-xs uppercase tracking-wider text-gray-400']) }}>
    {{ $value ?? $slot }}
</label>