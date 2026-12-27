<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $rooms = Room::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('room_number', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('rooms.index', compact('rooms', 'search'));
    }

    public function create(): View
    {
        return view('rooms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'room_number' => ['required', 'string', 'max:255', 'unique:rooms,room_number'],
            'capacity' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'in:Bureau,Salle de réunion,Autre'],
            'is_available' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $room = Room::create($validated);

            ActivityLogger::log(
                'Création',
                'Création de la salle : ' . $room->name,
                $room,
                null,
                $room->only([
                    'name',
                    'room_number',
                    'capacity',
                    'type',
                    'is_available',
                ])
            );
        });

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Salle ajoutée avec succès.');
    }

    public function edit(Room $room): View
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'room_number' => [
                'required',
                'string',
                'max:255',
                'unique:rooms,room_number,' . $room->id
            ],
            'capacity' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'in:Bureau,Salle de réunion,Autre'],
            'is_available' => ['required', 'boolean'],
        ]);

        $oldValues = $room->only([
            'name',
            'room_number',
            'capacity',
            'type',
            'is_available',
        ]);

        DB::transaction(function () use ($room, $validated, $oldValues) {
            $room->update($validated);

            ActivityLogger::log(
                'Modification',
                'Modification de la salle : ' . $room->name,
                $room,
                $oldValues,
                $room->only([
                    'name',
                    'room_number',
                    'capacity',
                    'type',
                    'is_available',
                ])
            );
        });

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Informations de la salle modifiées avec succès.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->appointments()->exists()) {
            return redirect()
                ->route('rooms.index')
                ->with('error', 'Impossible de supprimer cette salle car elle est liée à des rendez-vous.');
        }

        $oldValues = $room->only([
            'name',
            'room_number',
            'capacity',
            'type',
            'is_available',
        ]);

        $description = 'Suppression de la salle : ' . $room->name;

        DB::transaction(function () use ($room, $oldValues, $description) {
            ActivityLogger::log(
                'Suppression',
                $description,
                $room,
                $oldValues,
                null
            );

            $room->delete();
        });

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Salle supprimée avec succès.');
    }
}
