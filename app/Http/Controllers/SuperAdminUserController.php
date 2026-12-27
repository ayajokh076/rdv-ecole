<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class SuperAdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('role');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $roles = Role::whereIn('name', ['Admin', 'Super Admin'])
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create(): View
    {
        $roles = Role::whereIn('name', ['Admin', 'Super Admin'])
            ->orderBy('name')
            ->get();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->where(function ($query) {
                    $query->whereIn('name', ['Admin', 'Super Admin']);
                }),
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $validated['role_id'],
            ]);

            ActivityLogger::log(
                'Création',
                'Création du compte utilisateur : ' . $user->name,
                $user,
                null,
                [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role_id' => $user->role_id,
                ]
            );
        });

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user): View
    {
        $roles = Role::whereIn('name', ['Admin', 'Super Admin'])
            ->orderBy('name')
            ->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->where(function ($query) {
                    $query->whereIn('name', ['Admin', 'Super Admin']);
                }),
            ],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if (
            $user->id === auth()->id()
            && (int) $validated['role_id'] !== (int) $user->role_id
        ) {
            return back()->withInput()->withErrors([
                'role_id' => 'Vous ne pouvez pas modifier votre propre rôle.',
            ]);
        }

        if (
            $user->role?->name === 'Super Admin'
            && (int) $validated['role_id'] !== (int) $user->role_id
            && User::whereHas('role', function ($query) {
                $query->where('name', 'Super Admin');
            })->count() <= 1
        ) {
            return back()->withInput()->withErrors([
                'role_id' => 'Impossible de rétrograder le dernier Super Admin.',
            ]);
        }

        // Sauvegarder les anciennes valeurs
        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
        ];

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        DB::transaction(function () use (
            $user,
            $data,
            $oldValues
        ) {
            $user->update($data);

            ActivityLogger::log(
                'Modification',
                'Modification du compte utilisateur : ' . $user->name,
                $user,
                $oldValues,
                [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role_id' => $user->role_id,
                ]
            );
        });

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'user' => 'Vous ne pouvez pas supprimer votre propre compte.',
            ]);
        }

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

        // Sauvegarder les informations avant suppression
        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
        ];

        $description = 'Suppression du compte utilisateur : ' . $user->name;

        DB::transaction(function () use (
            $user,
            $oldValues,
            $description
        ) {
            ActivityLogger::log(
                'Suppression',
                $description,
                $user,
                $oldValues,
                null
            );

            $user->delete();
        });

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
