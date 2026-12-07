@props(['action', 'confirm' => 'Tem certeza que deseja excluir?', 'label' => 'Excluir'])

<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm(@js($confirm))">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'text-sm font-semibold text-red-600 hover:text-red-800']) }}>{{ $label }}</button>
</form>
