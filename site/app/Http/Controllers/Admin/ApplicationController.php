<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = [
            'vaga' => $request->integer('vaga') ?: null,
            'empresa' => $user->canManageContent() ? (string) $request->query('empresa', '') : '',
            'status' => ApplicationStatus::tryFrom((string) $request->query('status')),
            'busca' => trim((string) $request->query('busca', '')),
            'de' => $this->date($request->query('de')),
            'ate' => $this->date($request->query('ate')),
        ];

        // Filtros sem a situação: base para os contadores das abas.
        $base = JobApplication::visibleTo($user)
            ->when($filters['vaga'], fn ($q, $id) => $q->where('vacancy_id', $id))
            ->when($filters['empresa'] === 'consultoria', fn ($q) => $q->whereHas('vacancy', fn ($v) => $v->whereNull('company_id')))
            ->when(ctype_digit($filters['empresa']), fn ($q) => $q->whereHas('vacancy', fn ($v) => $v->where('company_id', (int) $filters['empresa'])))
            ->when($filters['busca'] !== '', fn (Builder $q) => $q->where(fn ($w) => $w
                ->where('name', 'like', '%'.$filters['busca'].'%')
                ->orWhere('email', 'like', '%'.$filters['busca'].'%')
                ->orWhere('city', 'like', '%'.$filters['busca'].'%')))
            ->when($filters['de'], fn ($q, $d) => $q->where('created_at', '>=', $d->startOfDay()))
            ->when($filters['ate'], fn ($q, $d) => $q->where('created_at', '<=', $d->endOfDay()));

        $counts = (clone $base)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $applications = (clone $base)
            ->with('vacancy.company')
            ->when($filters['status'], fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.applications.index', [
            'applications' => $applications,
            'filters' => $filters,
            'counts' => $counts,
            'vacancies' => Vacancy::manageableBy($user)->with('company')->withCount('applications')->orderBy('title')->get(),
            'companies' => $user->canManageContent() ? Company::whereHas('vacancies')->orderBy('name')->get(['id', 'name']) : collect(),
        ]);
    }

    public function show(JobApplication $application): View
    {
        Gate::authorize('view', $application);

        if (! $application->viewed_at) {
            $application->forceFill(['viewed_at' => now()])->saveQuietly();
        }

        return view('admin.applications.show', [
            'application' => $application->load('vacancy.company', 'editor'),
            'others' => JobApplication::visibleTo(request()->user())
                ->with('vacancy')
                ->where('email', $application->email)
                ->whereKeyNot($application->id)
                ->latest()->get(),
        ]);
    }

    public function resume(Request $request, JobApplication $application): StreamedResponse
    {
        Gate::authorize('view', $application);

        $disk = Storage::disk(JobApplication::DISK);
        abort_unless($disk->exists($application->resume_path), 404);

        // PDF abre no navegador; Word baixa.
        $inline = $request->boolean('ver') && str_ends_with(strtolower($application->resume_path), '.pdf');

        return $inline
            ? $disk->response($application->resume_path, $application->resume_name)
            : $disk->download($application->resume_path, $application->resume_name);
    }

    public function update(Request $request, JobApplication $application): RedirectResponse
    {
        Gate::authorize('update', $application);

        $data = $request->validate([
            'status' => ['required', Rule::enum(ApplicationStatus::class)],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $application->update($data + ['updated_by' => $request->user()->id]);

        return back()->with('flash.banner', 'Candidatura atualizada.');
    }

    public function destroy(JobApplication $application): RedirectResponse
    {
        Gate::authorize('delete', $application);
        $application->delete();

        return redirect()->route('painel.applications.index')->with('flash.banner', 'Candidatura excluída.');
    }

    private function date(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        return Carbon::createFromFormat('Y-m-d', $value) ?: null;
    }
}
