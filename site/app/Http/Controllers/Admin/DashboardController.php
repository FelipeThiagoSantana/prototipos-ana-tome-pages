<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Company;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isEmpresa()) {
            $company = $user->company;

            return view('admin.dashboard-empresa', [
                'company' => $company,
                'vacancies' => $company?->vacancies()->withCount('applications')->latest()->get() ?? collect(),
            ]);
        }

        return view('admin.dashboard', [
            'stats' => [
                'Vagas publicadas' => Vacancy::visible()->count(),
                'Artigos publicados' => Article::where('is_published', true)->count(),
                'Candidaturas não vistas' => JobApplication::whereNull('viewed_at')->count(),
                'Mensagens não lidas' => ContactMessage::whereNull('read_at')->count(),
                'Usuários ativos' => User::whereNull('blocked_at')->count(),
            ],
            'pendingCompanies' => $user->isAdmin() ? Company::where('status', ApprovalStatus::Pendente)->latest()->get() : collect(),
            'pendingVacancies' => $user->isAdmin() ? Vacancy::with('company')->where('status', ApprovalStatus::Pendente)->latest()->get() : collect(),
            'messages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
