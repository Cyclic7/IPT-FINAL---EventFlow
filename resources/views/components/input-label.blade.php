@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-2 block text-sm font-semibold uppercase tracking-[0.16em] text-slate-500']) }}>
    {{ $value ?? $slot }}
</label>
