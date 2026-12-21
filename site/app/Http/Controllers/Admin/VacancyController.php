<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VacancyController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = ApprovalStatus::tryFrom((string) $request->query('status'));

        $vacancies = Vacancy::with('company')->withCount('applications')
            ->when($user->isEmpresa(), fn ($q) => $q->where('company_id', $user->company->id))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw('case when status = ? then 0 else 1 end', [ApprovalStatus::Pendente->value])
            ->orderBy('sort_order')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.vacancies.index', compact('vacancies', 'status'));
    }

    public function create(): View
    {
        return view('admin.vacancies.form', ['vacancy' => new Vacancy(['is_new' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $this->validated($request);

        if ($user->isEmpresa()) {
            $data += ['company_id' => $user->company->id, 'status' => ApprovalStatus::Pendente];
            $message = 'Vaga enviada para aprovação do Administrador.';
        } else {
            $data += ['status' => ApprovalStatus::Aprovada, 'reviewed_at' => now(), 'reviewed_by' => $user->id];
            $message = 'Vaga publicada.';
        }

        Vacancy::create($data + ['user_id' => $user->id]);

        return redirect()->route('painel.vacancies.index')->with('flash.banner', $message);
    }

    public function edit(Vacancy $vacancy): View
    {
        Gate::authorize('update', $vacancy);

        return view('admin.vacancies.form', ['vacancy' => $vacancy]);
    }

    public function update(Request $request, Vacancy $vacancy): RedirectResponse
    {
        Gate::authorize('update', $vacancy);

        $data = $this->validated($request);
        $message = 'Vaga atualizada.';

        // Alterações feitas pela empresa voltam para análise.
        if ($request->user()->isEmpresa()) {
            $data += ['status' => ApprovalStatus::Pendente, 'reviewed_at' => null, 'reviewed_by' => null];
            $message = 'Vaga atualizada e enviada novamente para aprovação.';
        }

        $vacancy->update($data);

        return redirect()->route('painel.vacancies.index')->with('flash.banner', $message);
    }

    public function destroy(Vacancy $vacancy): RedirectResponse
    {
        Gate::authorize('delete', $vacancy);
        $vacancy->delete();

        return redirect()->route('painel.vacancies.index')->with('flash.banner', 'Vaga excluída.');
    }

    /** Aprovar ou rejeitar (somente Administrador). */
    public function review(Request $request, Vacancy $vacancy): RedirectResponse
    {
        Gate::authorize('review', $vacancy);

        $data = $request->validate([
            'status' => ['required', Rule::enum(ApprovalStatus::class)],
            'review_note' => ['nullable', 'string', 'max:255'],
        ]);

        $vacancy->update($data + ['reviewed_at' => now(), 'reviewed_by' => $request->user()->id]);

        return back()->with('flash.banner', 'Vaga '.mb_strtolower(ApprovalStatus::from($data['status'])->label()).'.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
            'location' => ['required', 'string', 'max:120'],
            'modality' => ['required', 'string', 'max:40'],
            'contract_type' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:10000'],
            'apply_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_new'] = $request->boolean('is_new');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
