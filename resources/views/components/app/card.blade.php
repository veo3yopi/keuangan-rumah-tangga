@props([
    'padding' => 'p-4 sm:p-5 md:p-6',
])

<div {{ $attributes->merge(['class' => "rounded-2xl bg-white shadow-sm {$padding}"]) }}>
    {{ $slot }}
</div>
