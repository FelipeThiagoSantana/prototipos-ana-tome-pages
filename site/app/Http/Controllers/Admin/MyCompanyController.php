<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyCompanyController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()->isEmpresa() && $request->user()->company, 403);

        return view('admin.my-company', ['company' => $request->user()->company]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isEmpresa() && $request->user()->company, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
            'about' => ['nullable', 'string', 'max:2000'],
        ]);

        $request->user()->company->update($data);

        return back()->with('flash.banner', 'Dados da empresa atualizados.');
    }
}
