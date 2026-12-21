@props(['variant' => 'primary'])

@php
$classes = match ($variant) {
    'secondary' => 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
    'danger' => 'border-transparent bg-red-600 text-white hover:bg-red-500',
    default => 'border-transparent bg-marsala text-white hover:bg-marsala-dark',
};
@endphp

<a {{ $attributes->merge(['class' => "inline-flex items-center rounded-md border px-4 py-2 text-xs font-semibold uppercase tracking-widest transition $classes"]) }}>
    {{ $slot }}
</a>
