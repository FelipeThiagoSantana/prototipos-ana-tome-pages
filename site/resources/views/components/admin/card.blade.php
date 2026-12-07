@props(['title' => null])

<div {{ $attributes->merge(['class' => 'overflow-hidden bg-white shadow-sm sm:rounded-lg']) }}>
    @if ($title)
        <div class="border-b border-gray-100 px-6 py-4">
            <h3 class="font-semibold text-petroleo">{{ $title }}</h3>
        </div>
    @endif
    {{ $slot }}
</div>
