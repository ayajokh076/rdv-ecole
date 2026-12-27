<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    // Afficher le formulaire d'inscription
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    // Créer un nouveau compte étudiant
    public function register(Request $request): RedirectResponse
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

        // Récupérer le rôle étudiant
        $role = Role::where('name', 'Etudiant')->first();

        if (!$role) {
            return back()->withErrors([
                'email' => 'Le rôle étudiant est introuvable.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        // Créer le compte et le profil étudiant
        DB::transaction(function () use ($validated, $role) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role_id' => $role->id,
            ]);

            Student::create([
                'user_id' => $user->id,
                'matricule' => $validated['matricule'],
                'filiere' => $validated['filiere'],
                'niveau' => $validated['niveau'],
                'telephone' => $validated['telephone'] ?? null,
                'adresse' => $validated['adresse'] ?? null,
            ]);
        });

        return redirect()
            ->route('login')
            ->with('success', 'Votre compte étudiant a été créé avec succès.');
    }
}