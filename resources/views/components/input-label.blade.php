@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-white font-impact']) }}>
    {{ $value ?? $slot }}
</label>
