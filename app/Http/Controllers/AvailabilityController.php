<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use App\Models\Professor;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class AvailabilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $availabilities = Availability::with('professor.user')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('professor.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('availabilities.index', compact(
            'availabilities',
            'search'
        ));
    }

    public function create(): View
    {
        $professors = Professor::with('user')->get();

        return view('availabilities.create', compact('professors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'professor_id' => ['required', 'exists:professors,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $this->checkAvailabilityConflict($validated);

        DB::transaction(function () use ($validated) {
            $availability = Availability::create($validated);

            ActivityLogger::log(
                'Création',
                'Création d’une disponibilité pour le professeur : '
                    . ($availability->professor?->user?->name ?? 'Inconnu'),
                $availability,
                null,
                $availability->only([
                    'professor_id',
                    'day_of_week',
                    'start_time',
                    'end_time',
                    'is_active',
                ])
            );
        });

        return redirect()
            ->route('availabilities.index')
            ->with('success', 'Disponibilité ajoutée avec succès.');
    }

    public function edit(Availability $availability): View
    {
        $professors = Professor::with('user')->get();

        return view('availabilities.edit', compact(
            'availability',
            'professors'
        ));
    }

    public function update(
        Request $request,
        Availability $availability
    ): RedirectResponse {

        $validated = $request->validate([
            'professor_id' => ['required', 'exists:professors,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $this->checkAvailabilityConflict(
            $validated,
            $availability->id
        );

        $oldValues = $availability->only([
            'professor_id',
            'day_of_week',
            'start_time',
            'end_time',
            'is_active',
        ]);

        DB::transaction(function () use (
            $availability,
            $validated,
            $oldValues
        ) {
            $availability->update($validated);

            ActivityLogger::log(
                'Modification',
                'Modification d’une disponibilité pour le professeur : '
                    . ($availability->professor?->user?->name ?? 'Inconnu'),
                $availability,
                $oldValues,
                $availability->only([
                    'professor_id',
                    'day_of_week',
                    'start_time',
                    'end_time',
                    'is_active',
                ])
            );
        });

        return redirect()
            ->route('availabilities.index')
            ->with('success', 'Disponibilité modifiée avec succès.');
    }

    public function destroy(Availability $availability): RedirectResponse
    {
        $oldValues = $availability->only([
            'professor_id',
            'day_of_week',
            'start_time',
            'end_time',
            'is_active',
        ]);

        $professorName = $availability->professor?->user?->name
            ?? 'Inconnu';

        DB::transaction(function () use (
            $availability,
            $oldValues,
            $professorName
        ) {
            ActivityLogger::log(
                'Suppression',
                'Suppression d’une disponibilité du professeur : '
                    . $professorName,
                $availability,
                $oldValues,
                null
            );

            $availability->delete();
        });

        return redirect()
            ->route('availabilities.index')
            ->with('success', 'Disponibilité supprimée avec succès.');
    }

    private function checkAvailabilityConflict(
        array $data,
        ?int $availabilityId = null
    ): void {

        if (!$data['is_active']) {
            return;
        }

        $query = Availability::query()
            ->where('professor_id', $data['professor_id'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('is_active', true)
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($availabilityId) {
            $query->where('id', '!=', $availabilityId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'start_time' => 'Cette disponibilité chevauche une autre disponibilité de ce professeur.',
            ]);
        }
    }
}
