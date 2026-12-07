<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = Role::tryFrom((string) $request->query('papel'));

        return view('admin.users.index', [
            'role' => $role,
            'users' => User::with('company')
                ->when($role, fn ($q) => $q->where('role', $role))
                ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                    ->where('name', 'like', '%'.$request->query('q').'%')
                    ->orWhere('email', 'like', '%'.$request->query('q').'%')))
                ->orderBy('name')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => Role::Usuario])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'role' => ['required', Rule::in([Role::Admin->value, Role::Usuario->value])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create([...$data, 'password' => Hash::make($data['password']), 'email_verified_at' => now()]);

        return redirect()->route('painel.users.index')->with('flash.banner', 'Usuário criado.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $roles = $user->isEmpresa() ? [Role::Empresa->value] : [Role::Admin->value, Role::Usuario->value];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in($roles)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ($user->is($request->user()) && $data['role'] !== Role::Admin->value) {
            return back()->withErrors(['role' => 'Você não pode remover o seu próprio acesso de Administrador.']);
        }

        $user->fill(collect($data)->except('password')->all());
        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return redirect()->route('painel.users.index')->with('flash.banner', 'Usuário atualizado.');
    }

    public function toggleBlock(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('flash.banner', 'Você não pode bloquear a si mesmo.')->with('flash.bannerStyle', 'danger');
        }

        $user->update(['blocked_at' => $user->isBlocked() ? null : now()]);

        return back()->with('flash.banner', $user->isBlocked() ? 'Usuário bloqueado.' : 'Usuário desbloqueado.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('flash.banner', 'Você não pode excluir a si mesmo.')->with('flash.bannerStyle', 'danger');
        }

        $user->delete();

        return redirect()->route('painel.users.index')->with('flash.banner', 'Usuário excluído.');
    }
}
