<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Professor;
use App\Models\Notification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProfessorAppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $professor = Professor::where('user_id', auth()->id())
            ->firstOrFail();

        $query = Appointment::where('professor_id', $professor->id)
            ->with([
                'student.user',
                'room',
            ]);

        // Recherche par nom d'étudiant ou sujet
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                    ->orWhereHas('student.user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filtrer par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrer par date
        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        $appointments = $query
            ->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view(
            'professors.appointments.index',
            compact('professor', 'appointments')
        );
    }


    public function update(
        Request $request,
        Appointment $appointment
    ): RedirectResponse {

        $professor = Professor::where('user_id', auth()->id())
            ->firstOrFail();

        if ($appointment->professor_id !== $professor->id) {
            abort(403, 'Vous ne pouvez pas modifier ce rendez-vous.');
        }

        if ($appointment->status !== 'Pending') {
            return back()->withErrors([
                'appointment' => 'Ce rendez-vous a déjà été traité.'
            ]);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Accepted,Refused'],
            'professor_note' => ['nullable', 'string', 'max:2000'],
        ]);

        // Sauvegarder les anciennes valeurs
        $oldValues = $appointment->only([
            'status',
            'professor_note',
        ]);

        DB::transaction(function () use (
            $appointment,
            $validated,
            $oldValues
        ) {

            // Modifier le rendez-vous
            $appointment->update([
                'status' => $validated['status'],
                'professor_note' => $validated['professor_note'] ?? null,
            ]);

            // Enregistrer l'activité
            $accepted = $validated['status'] === 'Accepted';

            ActivityLogger::log(
                $accepted ? 'Acceptation' : 'Refus',
                $accepted
                    ? 'Le professeur a accepté le rendez-vous : ' . $appointment->subject
                    : 'Le professeur a refusé le rendez-vous : ' . $appointment->subject,
                $appointment,
                $oldValues,
                $appointment->only([
                    'status',
                    'professor_note',
                ])
            );

            // Charger les informations de l'étudiant
            $appointment->load('student.user');

            // Envoyer une notification à l'étudiant
            if ($appointment->student && $appointment->student->user) {

                Notification::create([
                    'user_id' => $appointment->student->user_id,
                    'appointment_id' => $appointment->id,
                    'title' => $accepted
                        ? 'Rendez-vous accepté'
                        : 'Rendez-vous refusé',
                    'message' => $accepted
                        ? 'Votre demande de rendez-vous a été acceptée par le professeur.'
                        : 'Votre demande de rendez-vous a été refusée par le professeur.',
                    'type' => 'appointment_status',
                ]);
            }

        });

        return redirect()
            ->route('professor.appointments.index')
            ->with(
                'success',
                $validated['status'] === 'Accepted'
                    ? 'Le rendez-vous a été accepté avec succès.'
                    : 'Le rendez-vous a été refusé.'
            );
    }
}
