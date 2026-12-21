<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $status = ApprovalStatus::tryFrom((string) $request->query('status'));

        return view('admin.companies.index', [
            'status' => $status,
            'companies' => Company::with('user')->withCount('vacancies')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->orderByRaw('case when status = ? then 0 else 1 end', [ApprovalStatus::Pendente->value])
                ->latest()
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function show(Company $company): View
    {
        return view('admin.companies.show', ['company' => $company->load('user', 'reviewer', 'vacancies')]);
    }

    public function review(Request $request, Company $company): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(ApprovalStatus::class)],
            'review_note' => ['nullable', 'string', 'max:255'],
        ]);

        $company->update($data + ['reviewed_at' => now(), 'reviewed_by' => $request->user()->id]);

        return back()->with('flash.banner', 'Empresa '.mb_strtolower(ApprovalStatus::from($data['status'])->label()).'.');
    }

    /** Exclui a empresa, o usuário de acesso e as vagas dela. */
    public function destroy(Company $company): RedirectResponse
    {
        // Remove vagas uma a uma para apagar também os currículos recebidos.
        $company->vacancies()->each(fn ($vacancy) => $vacancy->delete());
        $company->user()->delete();

        return redirect()->route('painel.companies.index')->with('flash.banner', 'Empresa excluída.');
    }
}
