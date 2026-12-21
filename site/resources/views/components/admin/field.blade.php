@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'options' => [],
    'help' => null,
    'rows' => 4,
    'required' => false,
])

@php
    $id = 'f-'.str_replace(['[', ']', '.'], '-', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $current = old($errorKey, $value);
    $inputClass = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-petroleo focus:ring-petroleo';
@endphp

<div {{ $attributes }}>
    @if ($type === 'checkbox')
        <label for="{{ $id }}" class="inline-flex items-center gap-2">
            <input type="hidden" name="{{ $name }}" value="0">
            <input id="{{ $id }}" type="checkbox" name="{{ $name }}" value="1" @checked($current) class="rounded border-gray-300 text-petroleo shadow-sm focus:ring-petroleo">
            <span class="text-sm text-gray-700">{{ $label }}</span>
        </label>
    @else
        @if ($label)
            <x-label for="{{ $id }}" :value="$label" />
        @endif

        @if ($type === 'textarea')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) class="{{ $inputClass }}">{{ $current }}</textarea>
        @elseif ($type === 'select')
            <select id="{{ $id }}" name="{{ $name }}" @required($required) class="{{ $inputClass }}">
                @foreach ($options as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
                @endforeach
            </select>
        @elseif ($type === 'datalist')
            <input id="{{ $id }}" name="{{ $name }}" value="{{ $current }}" list="{{ $id }}-list" @required($required) class="{{ $inputClass }}">
            <datalist id="{{ $id }}-list">
                @foreach ($options as $opt)
                    <option value="{{ $opt }}">
                @endforeach
            </datalist>
        @elseif ($type === 'file')
            <input id="{{ $id }}" type="file" name="{{ $name }}" accept="image/*" class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-cinza-light file:px-4 file:py-2 file:text-sm file:font-semibold file:text-petroleo hover:file:bg-cinza">
        @else
            <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" @required($required) class="{{ $inputClass }}">
        @endif
    @endif

    @if ($help)
        <p class="mt-1 text-xs text-gray-500">{{ $help }}</p>
    @endif
    <x-input-error for="{{ $errorKey }}" class="mt-1" />
</div>
