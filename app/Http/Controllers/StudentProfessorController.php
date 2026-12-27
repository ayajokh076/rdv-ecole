<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentProfessorController extends Controller
{
    /**
     * Afficher la liste des professeurs.
     */
    public function index(Request $request): View
    {
        $query = Professor::with([
            'user',
            'availabilities' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('day_of_week')
                    ->orderBy('start_time');
            }
        ]);

        // Recherche par nom ou spécialité.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhere('specialite', 'like', "%{$search}%");
            });
        }

        $professors = $query
            ->orderBy('id', 'desc')
            ->paginate(9)
            ->withQueryString();

        return view(
            'students.professors.index',
            compact('professors')
        );
    }

    /**
     * Afficher les détails d'un professeur.
     */
    public function show(Professor $professor): View
    {
        $professor->load([
            'user',
            'availabilities' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('day_of_week')
                    ->orderBy('start_time');
            }
        ]);

        $days = [
            0 => 'Dimanche',
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
            6 => 'Samedi',
        ];

        return view(
            'students.professors.show',
            compact('professor', 'days')
        );
    }
}
