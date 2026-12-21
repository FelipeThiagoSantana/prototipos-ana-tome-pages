<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Vacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function store(Request $request, Vacancy $vacancy): RedirectResponse
    {
        abort_unless(Vacancy::visible()->whereKey($vacancy->id)->exists(), 404);

        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('job_applications')->where('vacancy_id', $vacancy->id)],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:120'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'message' => ['nullable', 'string', 'max:3000'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'consent' => ['accepted'],
        ], [
            'email.unique' => 'Já recebemos uma candidatura com este e-mail para esta vaga.',
            'resume.mimes' => 'Envie o currículo em PDF, DOC ou DOCX.',
            'resume.max' => 'O currículo deve ter no máximo 5 MB.',
            'consent.accepted' => 'Para enviar a candidatura, autorize o uso dos seus dados.',
        ]);

        $file = $request->file('resume');
        $path = $file->store(JobApplication::resumeFolder($vacancy->id), JobApplication::DISK);

        $vacancy->applications()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'city' => $data['city'] ?? null,
            'linkedin_url' => $data['linkedin_url'] ?? null,
            'message' => $data['message'] ?? null,
            'resume_path' => $path,
            'resume_name' => mb_substr($file->getClientOriginalName(), 0, 255),
        ]);

        return redirect(route('site.vacancy', $vacancy).'#candidatura')->with('candidatura_ok', true);
    }
}
