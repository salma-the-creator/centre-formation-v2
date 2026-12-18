<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * A3 — Gestion des comptes utilisateurs par l'administrateur.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));
        $role = $request->query('role');

        $users = User::query()
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('name', 'like', "%{$recherche}%")
                        ->orWhere('email', 'like', "%{$recherche}%");
                });
            })
            ->when(in_array($role, User::ROLES, true), fn ($query) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.comptes.index', compact('users', 'recherche', 'role'));
    }

    public function create(): View
    {
        return view('admin.comptes.create', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create($validated); // mot de passe haché par le cast 'hashed'

        return redirect()->route('admin.comptes.index')
            ->with('success', 'Le compte a été créé.');
    }

    public function edit(User $user): View
    {
        return view('admin.comptes.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        if ($validated['role'] !== $user->role) {
            $this->verifierChangementDeRole($request, $user, $validated['role']);
        }

        $user->update($validated);

        return redirect()->route('admin.comptes.index')
            ->with('success', 'Le compte a été modifié.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update(['password' => $validated['password']]);

        return redirect()->route('admin.comptes.edit', $user)
            ->with('success', "Le mot de passe de {$user->name} a été réinitialisé.");
    }

    /**
     * Empêche les changements de rôle qui casseraient l'application.
     */
    private function verifierChangementDeRole(Request $request, User $user, string $nouveauRole): void
    {
        if ($user->is($request->user())) {
            throw ValidationException::withMessages([
                'role' => 'Vous ne pouvez pas modifier votre propre rôle.',
            ]);
        }

        if ($user->etudiant()->exists() || $user->formateur()->exists()) {
            throw ValidationException::withMessages([
                'role' => "Ce compte est lié à une fiche {$user->role} : son rôle ne peut pas être changé.",
            ]);
        }
    }
}
