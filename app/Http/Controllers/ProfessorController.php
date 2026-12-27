<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use App\Models\User;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProfessorController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $professors = Professor::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('matricule', 'like', "%{$search}%")
                        ->orWhere('specialite', 'like', "%{$search}%")
                        ->orWhere('departement', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('professors.index', compact('professors', 'search'));
    }

    public function create(): View
    {
        return view('professors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'matricule' => ['required', 'string', 'max:255', 'unique:professors,matricule'],
            'specialite' => ['required', 'string', 'max:255'],
            'departement' => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'bureau' => ['nullable', 'string', 'max:255'],
        ]);

        $role = Role::where('name', 'Professeur')->firstOrFail();

        DB::transaction(function () use ($validated, $role) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $role->id,
            ]);

            $professor = Professor::create([
                'user_id' => $user->id,
                'matricule' => $validated['matricule'],
                'specialite' => $validated['specialite'],
                'departement' => $validated['departement'],
                'telephone' => $validated['telephone'] ?? null,
                'bureau' => $validated['bureau'] ?? null,
            ]);

            ActivityLogger::log(
                'Création',
                'Création du compte professeur : ' . $user->name,
                $professor,
                null,
                [
                    'name' => $user->name,
                    'email' => $user->email,
                    'matricule' => $professor->matricule,
                    'specialite' => $professor->specialite,
                    'departement' => $professor->departement,
                    'telephone' => $professor->telephone,
                    'bureau' => $professor->bureau,
                ]
            );
        });

        return redirect()
            ->route('professors.index')
            ->with('success', 'Professeur ajouté avec succès.');
    }

    public function edit(Professor $professor): View
    {
        $professor->load('user');

        return view('professors.edit', compact('professor'));
    }

    public function update(Request $request, Professor $professor): RedirectResponse
    {
        $professor->load('user');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($professor->user_id),
            ],
            'matricule' => [
                'required',
                'string',
                'max:255',
                Rule::unique('professors', 'matricule')->ignore($professor->id),
            ],
            'specialite' => ['required', 'string', 'max:255'],
            'departement' => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'bureau' => ['nullable', 'string', 'max:255'],
        ]);

        $oldValues = [
            'name' => $professor->user->name,
            'email' => $professor->user->email,
            'matricule' => $professor->matricule,
            'specialite' => $professor->specialite,
            'departement' => $professor->departement,
            'telephone' => $professor->telephone,
            'bureau' => $professor->bureau,
        ];

        DB::transaction(function () use ($validated, $professor, $oldValues) {
            $professor->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $professor->update([
                'matricule' => $validated['matricule'],
                'specialite' => $validated['specialite'],
                'departement' => $validated['departement'],
                'telephone' => $validated['telephone'] ?? null,
                'bureau' => $validated['bureau'] ?? null,
            ]);

            ActivityLogger::log(
                'Modification',
                'Modification du dossier professeur : ' . $professor->user->name,
                $professor,
                $oldValues,
                [
                    'name' => $professor->user->name,
                    'email' => $professor->user->email,
                    'matricule' => $professor->matricule,
                    'specialite' => $professor->specialite,
                    'departement' => $professor->departement,
                    'telephone' => $professor->telephone,
                    'bureau' => $professor->bureau,
                ]
            );
        });

        return redirect()
            ->route('professors.index')
            ->with('success', 'Informations du professeur modifiées avec succès.');
    }

    public function destroy(Professor $professor): RedirectResponse
    {
        $professor->load('user');

        $user = $professor->user;

        $oldValues = [
            'name' => $user?->name,
            'email' => $user?->email,
            'matricule' => $professor->matricule,
            'specialite' => $professor->specialite,
            'departement' => $professor->departement,
            'telephone' => $professor->telephone,
            'bureau' => $professor->bureau,
        ];

        $description = 'Suppression du dossier professeur : '
            . ($user?->name ?? 'Professeur');

        DB::transaction(function () use (
            $professor,
            $user,
            $oldValues,
            $description
        ) {
            ActivityLogger::log(
                'Suppression',
                $description,
                $professor,
                $oldValues,
                null
            );

            $professor->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('professors.index')
            ->with('success', 'Professeur supprimé avec succès.');
    }
}
