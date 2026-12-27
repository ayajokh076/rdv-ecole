<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Afficher tous les utilisateurs.
     */
    public function index(Request $request): View
    {
        $query = User::with('role');

        // Recherche par nom ou email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtrer par rôle
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $roles = Role::orderBy('name')->get();

        return view('users.index', compact('users', 'roles'));
    }


    /**
     * Afficher le formulaire de création.
     */
    public function create(): View
    {
        $roles = Role::orderBy('name')->get();

        return view('users.create', compact('roles'));
    }


    /**
     * Enregistrer un nouvel utilisateur.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],

            'role_id' => [
                'required',
                'integer',
                'exists:roles,id',
            ],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }


    /**
     * Afficher le formulaire de modification.
     */
    public function edit(User $user): View
    {
        $roles = Role::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles'));
    }


    /**
     * Modifier un utilisateur.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role_id' => [
                'required',
                'integer',
                'exists:roles,id',
            ],

            'password' => [
                'nullable',
                'confirmed',
                Password::min(8),
            ],
        ]);

        // Empêcher de modifier son propre rôle
        if ($user->id === auth()->id()
            && (int) $validated['role_id'] !== (int) $user->role_id) {

            return back()
                ->withInput()
                ->withErrors([
                    'role_id' => 'Vous ne pouvez pas modifier votre propre rôle.',
                ]);
        }

        // Empêcher de rétrograder le dernier Super Admin
        $currentRole = $user->role?->name;
        $newRole = Role::find($validated['role_id']);

        if (
            $currentRole === 'Super Admin'
            && $newRole?->name !== 'Super Admin'
            && User::whereHas('role', function ($query) {
                $query->where('name', 'Super Admin');
            })->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role_id' => 'Impossible de rétrograder le dernier Super Admin.',
                ]);
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
        ];

        // Changer le mot de passe uniquement s'il est renseigné
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }


    /**
     * Supprimer un utilisateur.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Empêcher la suppression de son propre compte
        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'user' => 'Vous ne pouvez pas supprimer votre propre compte.',
            ]);
        }

        // Empêcher la suppression du dernier Super Admin
        if (
            $user->role?->name === 'Super Admin'
            && User::whereHas('role', function ($query) {
                $query->where('name', 'Super Admin');
            })->count() <= 1
        ) {
            return back()->withErrors([
                'user' => 'Impossible de supprimer le dernier Super Admin.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
