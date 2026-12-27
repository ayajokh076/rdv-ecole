<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Professor;
use App\Models\AdministrativeService;
use App\Models\Notification;
use App\Models\Availability;
use App\Models\Student;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentAppointmentController extends Controller
{
    public function index(): View
    {
        $student = Student::where('user_id', auth()->id())
            ->firstOrFail();

        $appointments = Appointment::where('student_id', $student->id)
            ->with([
                'professor.user',
                'administrativeService'
            ])
            ->latest('appointment_date')
            ->paginate(10);

        return view(
            'students.appointments.index',
            compact('student', 'appointments')
        );
    }

    public function create(): View
    {
        $professors = Professor::with('user')->get();

        $services = AdministrativeService::where('is_active', true)
            ->get();

        return view(
            'students.appointments.create',
            compact('professors', 'services')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $student = Student::where('user_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'professor_id' => [
                'nullable',
                'integer',
                'exists:professors,id'
            ],

            'administrative_service_id' => [
                'nullable',
                'integer',
                'exists:administrative_services,id'
            ],

            'appointment_date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],

            'start_time' => [
                'required',
                'date_format:H:i'
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time'
            ],

            'subject' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],
        ]);

        $hasProfessor = !empty($validated['professor_id']);
        $hasService = !empty($validated['administrative_service_id']);

        if ($hasProfessor === $hasService) {
            return back()
                ->withInput()
                ->withErrors([
                    'professor_id' => 'Veuillez choisir un professeur ou un service administratif, mais pas les deux.'
                ]);
        }

        // Vérifier la disponibilité du service
        if ($hasService) {
            $service = AdministrativeService::findOrFail(
                $validated['administrative_service_id']
            );

            if (!$service->is_active) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'administrative_service_id' => 'Ce service administratif n’est pas disponible.'
                    ]);
            }
        }

        // Vérifier la disponibilité du professeur
        if ($hasProfessor) {
            $professor = Professor::findOrFail(
                $validated['professor_id']
            );

            $date = Carbon::parse(
                $validated['appointment_date']
            );

            $dayOfWeek = $date->dayOfWeek;

            $availability = Availability::where(
                'professor_id',
                $professor->id
            )
                ->where('day_of_week', $dayOfWeek)
                ->where('is_active', true)
                ->where('start_time', '<=', $validated['start_time'])
                ->where('end_time', '>=', $validated['end_time'])
                ->exists();

            if (!$availability) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'start_time' => 'Le professeur n’est pas disponible à cette date ou à cette heure.'
                    ]);
            }
        }

        // Vérifier les conflits de rendez-vous
        $conflictQuery = Appointment::where(
            'appointment_date',
            $validated['appointment_date']
        )
            ->whereNotIn('status', ['Refused', 'Cancelled'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time']);

        // Vérifier les conflits pour l'étudiant
        $studentConflict = (clone $conflictQuery)
            ->where('student_id', $student->id)
            ->exists();

        if ($studentConflict) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Vous avez déjà un rendez-vous pendant cette période.'
                ]);
        }

        // Vérifier les conflits pour le professeur
        if ($hasProfessor) {
            $professorConflict = (clone $conflictQuery)
                ->where('professor_id', $validated['professor_id'])
                ->exists();

            if ($professorConflict) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'start_time' => 'Ce professeur a déjà un rendez-vous pendant cette période.'
                    ]);
            }
        }

        // Vérifier les conflits pour le service
        if ($hasService) {
            $serviceConflict = (clone $conflictQuery)
                ->where(
                    'administrative_service_id',
                    $validated['administrative_service_id']
                )
                ->exists();

            if ($serviceConflict) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'start_time' => 'Ce service a déjà un rendez-vous pendant cette période.'
                    ]);
            }
        }

        // Créer le rendez-vous et les notifications
        DB::transaction(function () use ($validated, $student) {

            $appointment = Appointment::create([
                'student_id' => $student->id,

                'professor_id' => $validated['professor_id'] ?? null,

                'administrative_service_id' =>
                    $validated['administrative_service_id'] ?? null,

                'appointment_date' => $validated['appointment_date'],

                'start_time' => $validated['start_time'],

                'end_time' => $validated['end_time'],

                'subject' => $validated['subject'],

                'description' => $validated['description'] ?? null,

                'status' => 'Pending',
            ]);

            // Enregistrer l'activité dans l'historique
            ActivityLogger::log(
                'Création',
                'L’étudiant a envoyé une demande de rendez-vous : '
                    . $appointment->subject,
                $appointment,
                null,
                [
                    'professor_id' => $appointment->professor_id,
                    'administrative_service_id' =>
                        $appointment->administrative_service_id,
                    'appointment_date' =>
                        $appointment->appointment_date?->format('Y-m-d'),
                    'start_time' => $appointment->start_time,
                    'end_time' => $appointment->end_time,
                    'subject' => $appointment->subject,
                    'status' => $appointment->status,
                ]
            );

            // Notification pour l'étudiant
            Notification::create([
                'user_id' => auth()->id(),
                'appointment_id' => $appointment->id,
                'title' => 'Demande de rendez-vous enregistrée',
                'message' => 'Votre demande de rendez-vous a été envoyée avec succès. Elle est en attente de confirmation.',
                'type' => 'appointment_created',
            ]);

            // Notification pour le professeur
            if ($appointment->professor_id) {

                $professor = Professor::with('user')
                    ->find($appointment->professor_id);

                if ($professor && $professor->user) {
                    Notification::create([
                        'user_id' => $professor->user_id,
                        'appointment_id' => $appointment->id,
                        'title' => 'Nouvelle demande de rendez-vous',
                        'message' => 'Un étudiant vous a envoyé une demande de rendez-vous : '
                            . $appointment->subject,
                        'type' => 'appointment_created',
                    ]);
                }
            }
        });

        return redirect()
            ->route('student.appointments.index')
            ->with(
                'success',
                'Votre demande de rendez-vous a été envoyée avec succès.'
            );
    }

    public function cancel(Appointment $appointment): RedirectResponse
    {
        $student = Student::where('user_id', auth()->id())
            ->firstOrFail();

        if ($appointment->student_id !== $student->id) {
            abort(403);
        }

        if ($appointment->status !== 'Pending') {
            return back()->withErrors([
                'appointment' => 'Seuls les rendez-vous en attente peuvent être annulés.'
            ]);
        }

        DB::transaction(function () use ($appointment) {

            $oldValues = [
                'status' => $appointment->status,
            ];

            $appointment->update([
                'status' => 'Cancelled',
            ]);

            // Enregistrer l'annulation dans l'historique
            ActivityLogger::log(
                'Annulation',
                'L’étudiant a annulé sa demande de rendez-vous : '
                    . $appointment->subject,
                $appointment,
                $oldValues,
                [
                    'status' => $appointment->status,
                ]
            );

            // Notification pour le professeur
            if ($appointment->professor) {

                $professor = $appointment->professor;

                if ($professor->user) {
                    Notification::create([
                        'user_id' => $professor->user_id,
                        'appointment_id' => $appointment->id,
                        'title' => 'Rendez-vous annulé',
                        'message' => 'Un étudiant a annulé sa demande de rendez-vous : '
                            . $appointment->subject,
                        'type' => 'appointment_cancelled',
                    ]);
                }
            }
        });

        return back()->with(
            'success',
            'Votre rendez-vous a été annulé.'
        );
    }
}
