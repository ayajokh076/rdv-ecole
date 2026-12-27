<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::with('user');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('matricule', 'like', "%{$search}%")
                    ->orWhere('filiere', 'like', "%{$search}%")
                    ->orWhere('niveau', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'matricule' => ['required', 'string', 'max:255', 'unique:students,matricule'],
            'filiere' => ['required', 'string', 'max:255'],
            'niveau' => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'adresse' => ['nullable', 'string'],
        ]);

        $role = Role::where('name', 'Etudiant')->firstOrFail();

        DB::transaction(function () use ($validated, $role) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $role->id,
            ]);

            $student = Student::create([
                'user_id' => $user->id,
                'matricule' => $validated['matricule'],
                'filiere' => $validated['filiere'],
                'niveau' => $validated['niveau'],
                'telephone' => $validated['telephone'] ?? null,
                'adresse' => $validated['adresse'] ?? null,
            ]);

            ActivityLogger::log(
                'Création',
                'Création du dossier étudiant : ' . $user->name,
                $student,
                null,
                [
                    'name' => $user->name,
                    'email' => $user->email,
                    'matricule' => $student->matricule,
                    'filiere' => $student->filiere,
                    'niveau' => $student->niveau,
                ]
            );
        });

        return redirect()->route('students.index')
            ->with('success', 'Étudiant créé avec succès.');
    }

    public function edit(Student $student): View
    {
        $student->load('user');

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->load('user');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($student->user_id),
            ],
            'matricule' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'matricule')->ignore($student->id),
            ],
            'filiere' => ['required', 'string', 'max:255'],
            'niveau' => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'adresse' => ['nullable', 'string'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $oldValues = [
            'name' => $student->user->name,
            'email' => $student->user->email,
            'matricule' => $student->matricule,
            'filiere' => $student->filiere,
            'niveau' => $student->niveau,
            'telephone' => $student->telephone,
            'adresse' => $student->adresse,
        ];

        DB::transaction(function () use ($validated, $student, $oldValues) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $student->user->update($userData);

            $student->update([
                'matricule' => $validated['matricule'],
                'filiere' => $validated['filiere'],
                'niveau' => $validated['niveau'],
                'telephone' => $validated['telephone'] ?? null,
                'adresse' => $validated['adresse'] ?? null,
            ]);

            ActivityLogger::log(
                'Modification',
                'Modification du dossier étudiant : ' . $student->user->name,
                $student,
                $oldValues,
                [
                    'name' => $student->user->name,
                    'email' => $student->user->email,
                    'matricule' => $student->matricule,
                    'filiere' => $student->filiere,
                    'niveau' => $student->niveau,
                    'telephone' => $student->telephone,
                    'adresse' => $student->adresse,
                ]
            );
        });

        return redirect()->route('students.index')
            ->with('success', 'Étudiant modifié avec succès.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->load('user');

        $userName = $student->user->name;
        $oldValues = [
            'name' => $student->user->name,
            'email' => $student->user->email,
            'matricule' => $student->matricule,
            'filiere' => $student->filiere,
            'niveau' => $student->niveau,
        ];

        DB::transaction(function () use ($student, $userName, $oldValues) {
            ActivityLogger::log(
                'Suppression',
                'Suppression du dossier étudiant : ' . $userName,
                $student,
                $oldValues,
                null
            );

            $student->user->delete();
        });

        return redirect()->route('students.index')
            ->with('success', 'Étudiant supprimé avec succès.');
    }
}
