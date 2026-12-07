@can('review', $vacancy)
<div class="flex items-center gap-2" x-data="{ note: '' }">
    @if ($vacancy->status !== \App\Enums\ApprovalStatus::Aprovada)
        <form method="POST" action="{{ route('painel.vacancies.review', $vacancy) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="aprovada">
            <button class="rounded-md bg-emerald-600 px-3 py-1 text-xs font-semibold text-white hover:bg-emerald-500">Aprovar</button>
        </form>
    @endif
    @if ($vacancy->status !== \App\Enums\ApprovalStatus::Rejeitada)
        <form method="POST" action="{{ route('painel.vacancies.review', $vacancy) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="rejeitada">
            <button class="rounded-md bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-300">Rejeitar</button>
        </form>
    @endif
</div>
@endcan
