<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class ProfessorAvailabilityController extends Controller
{
    public function index(): View
    {
        $professor = auth()->user()->professor;

        if (!$professor) {
            abort(403, 'Profil professeur introuvable.');
        }

        $availabilities = Availability::where('professor_id', $professor->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(10);

        return view(
            'professors.availabilities.index',
            compact('availabilities')
        );
    }

    public function create(): View
    {
        if (!auth()->user()->professor) {
            abort(403, 'Profil professeur introuvable.');
        }

        return view('professors.availabilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $professor = auth()->user()->professor;

        if (!$professor) {
            abort(403, 'Profil professeur introuvable.');
        }

        $validated = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['professor_id'] = $professor->id;
        $validated['is_active'] = $request->boolean('is_active');

        $this->checkAvailabilityConflict($validated);

        DB::transaction(function () use ($validated) {
            $availability = Availability::create($validated);

            ActivityLogger::log(
                'Création',
                'Le professeur a créé une disponibilité.',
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
            ->route('professor.availabilities.index')
            ->with('success', 'Disponibilité ajoutée avec succès.');
    }

    public function edit(Availability $availability): View
    {
        $this->authorizeOwnership($availability);

        return view(
            'professors.availabilities.edit',
            compact('availability')
        );
    }

    public function update(
        Request $request,
        Availability $availability
    ): RedirectResponse {
        $this->authorizeOwnership($availability);

        $professor = auth()->user()->professor;

        $validated = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['professor_id'] = $professor->id;
        $validated['is_active'] = $request->boolean('is_active');

        $this->checkAvailabilityConflict($validated, $availability->id);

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
                'Le professeur a modifié une disponibilité.',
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
            ->route('professor.availabilities.index')
            ->with('success', 'Disponibilité modifiée avec succès.');
    }

    public function destroy(Availability $availability): RedirectResponse
    {
        $this->authorizeOwnership($availability);

        $oldValues = $availability->only([
            'professor_id',
            'day_of_week',
            'start_time',
            'end_time',
            'is_active',
        ]);

        DB::transaction(function () use ($availability, $oldValues) {
            ActivityLogger::log(
                'Suppression',
                'Le professeur a supprimé une disponibilité.',
                $availability,
                $oldValues,
                null
            );

            $availability->delete();
        });

        return redirect()
            ->route('professor.availabilities.index')
            ->with('success', 'Disponibilité supprimée avec succès.');
    }

    private function authorizeOwnership(Availability $availability): void
    {
        $professor = auth()->user()->professor;

        if (!$professor || $availability->professor_id !== $professor->id) {
            abort(403, 'Vous ne pouvez pas modifier cette disponibilité.');
        }
    }

    private function checkAvailabilityConflict(
        array $data,
        ?int $availabilityId = null
    ): void {
        if (!$data['is_active']) {
            return;
        }

        $query = Availability::where('professor_id', $data['professor_id'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('is_active', true)
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($availabilityId) {
            $query->where('id', '!=', $availabilityId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'start_time' => 'Cette disponibilité chevauche une autre disponibilité.',
            ]);
        }
    }
}
