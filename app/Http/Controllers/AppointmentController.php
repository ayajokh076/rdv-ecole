<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Student;
use App\Models\Professor;
use App\Models\Room;
use App\Models\AdministrativeService;
use App\Models\Availability;
use App\Models\Notification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Afficher la liste des rendez-vous.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $appointments = Appointment::query()
            ->with([
                'student.user',
                'professor.user',
                'administrativeService',
                'room'
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('subject', 'like', "%{$search}%")
                        ->orWhereHas('student.user', function ($studentQuery) use ($search) {
                            $studentQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('professor.user', function ($professorQuery) use ($search) {
                            $professorQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('appointment_date')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', compact(
            'appointments',
            'search',
            'status'
        ));
    }


    /**
     * Afficher le formulaire de création.
     */
    public function create(): View
    {
        $students = Student::with('user')->get();

        $professors = Professor::with('user')->get();

        $services = AdministrativeService::where('is_active', true)->get();

        $rooms = Room::where('is_available', true)->get();

        return view('appointments.create', compact(
            'students',
            'professors',
            'services',
            'rooms'
        ));
    }


    /**
     * Enregistrer un nouveau rendez-vous.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'exists:students,id'
            ],

            'professor_id' => [
                'nullable',
                'required_without:administrative_service_id',
                'exists:professors,id'
            ],

            'administrative_service_id' => [
                'nullable',
                'required_without:professor_id',
                'exists:administrative_services,id'
            ],

            'room_id' => [
                'nullable',
                'exists:rooms,id'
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

        if (
            !empty($validated['professor_id']) &&
            !empty($validated['administrative_service_id'])
        ) {
            throw ValidationException::withMessages([
                'professor_id' => 'Choisissez un professeur ou un service administratif, pas les deux.',
            ]);
        }

        $this->checkProfessorAvailability($validated);

        $validated['status'] = 'Pending';

        $this->checkConflicts($validated);

        DB::transaction(function () use ($validated) {

            $appointment = Appointment::create($validated);

            $appointment->load([
                'student.user',
                'professor.user'
            ]);

            // Enregistrer l'activité
            ActivityLogger::log(
                'Création',
                'Création du rendez-vous : ' . $appointment->subject,
                $appointment,
                null,
                $validated
            );

            // Notification pour l'étudiant
            if ($appointment->student && $appointment->student->user) {
                Notification::create([
                    'user_id' => $appointment->student->user_id,
                    'appointment_id' => $appointment->id,
                    'title' => 'Demande de rendez-vous enregistrée',
                    'message' => 'Votre demande de rendez-vous a été enregistrée avec succès. Elle est actuellement en attente de confirmation.',
                    'type' => 'appointment_created',
                ]);
            }

            // Notification pour le professeur
            if ($appointment->professor && $appointment->professor->user) {
                Notification::create([
                    'user_id' => $appointment->professor->user_id,
                    'appointment_id' => $appointment->id,
                    'title' => 'Nouvelle demande de rendez-vous',
                    'message' => 'Un étudiant vous a envoyé une nouvelle demande de rendez-vous : ' . $appointment->subject,
                    'type' => 'appointment_created',
                ]);
            }
        });

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Rendez-vous ajouté avec succès.');
    }


    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Appointment $appointment): View
    {
        $students = Student::with('user')->get();

        $professors = Professor::with('user')->get();

        $services = AdministrativeService::where('is_active', true)->get();

        $rooms = Room::where('is_available', true)->get();

        return view('appointments.edit', compact(
            'appointment',
            'students',
            'professors',
            'services',
            'rooms'
        ));
    }


    /**
     * Modifier un rendez-vous.
     */
    public function update(
        Request $request,
        Appointment $appointment
    ): RedirectResponse {

        $validated = $request->validate([
            'student_id' => [
                'required',
                'exists:students,id'
            ],

            'professor_id' => [
                'nullable',
                'required_without:administrative_service_id',
                'exists:professors,id'
            ],

            'administrative_service_id' => [
                'nullable',
                'required_without:professor_id',
                'exists:administrative_services,id'
            ],

            'room_id' => [
                'nullable',
                'exists:rooms,id'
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

            'status' => [
                'required',
                'in:Pending,Accepted,Refused,Cancelled,Completed'
            ],

            'professor_note' => [
                'nullable',
                'string'
            ],
        ]);

        if (
            !empty($validated['professor_id']) &&
            !empty($validated['administrative_service_id'])
        ) {
            throw ValidationException::withMessages([
                'professor_id' => 'Choisissez un professeur ou un service administratif, pas les deux.',
            ]);
        }

        $this->checkProfessorAvailability($validated);

        $this->checkConflicts($validated, $appointment->id);

        // Sauvegarder les anciennes valeurs
        $oldValues = $appointment->only([
            'student_id',
            'professor_id',
            'administrative_service_id',
            'room_id',
            'appointment_date',
            'start_time',
            'end_time',
            'subject',
            'description',
            'status',
            'professor_note',
        ]);

        DB::transaction(function () use (
            $appointment,
            $validated,
            $oldValues
        ) {

            $appointment->update($validated);

            // Enregistrer les nouvelles valeurs
            $newValues = $appointment->only([
                'student_id',
                'professor_id',
                'administrative_service_id',
                'room_id',
                'appointment_date',
                'start_time',
                'end_time',
                'subject',
                'description',
                'status',
                'professor_note',
            ]);

            ActivityLogger::log(
                'Modification',
                'Modification du rendez-vous : ' . $appointment->subject,
                $appointment,
                $oldValues,
                $newValues
            );

            // Notification uniquement si le statut change
            if (
                $oldValues['status'] !== $appointment->status &&
                in_array($appointment->status, ['Accepted', 'Refused'], true)
            ) {
                $appointment->load('student.user');

                if ($appointment->student && $appointment->student->user) {

                    if ($appointment->status === 'Accepted') {
                        $title = 'Rendez-vous accepté';

                        $message = 'Votre rendez-vous "' .
                            $appointment->subject .
                            '" a été accepté.';
                    } else {
                        $title = 'Rendez-vous refusé';

                        $message = 'Votre rendez-vous "' .
                            $appointment->subject .
                            '" a été refusé.';
                    }

                    Notification::create([
                        'user_id' => $appointment->student->user_id,
                        'appointment_id' => $appointment->id,
                        'title' => $title,
                        'message' => $message,
                        'type' => 'appointment_status',
                    ]);
                }
            }
        });

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Rendez-vous modifié avec succès.');
    }


    /**
     * Supprimer un rendez-vous.
     */
    public function destroy(Appointment $appointment): RedirectResponse
    {
        DB::transaction(function () use ($appointment) {

            $description = 'Suppression du rendez-vous : ' . $appointment->subject;

            $oldValues = $appointment->only([
                'student_id',
                'professor_id',
                'administrative_service_id',
                'room_id',
                'appointment_date',
                'start_time',
                'end_time',
                'subject',
                'description',
                'status',
                'professor_note',
            ]);

            // Enregistrer l'activité avant la suppression
            ActivityLogger::log(
                'Suppression',
                $description,
                $appointment,
                $oldValues,
                null
            );

            $appointment->delete();
        });

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Rendez-vous supprimé avec succès.');
    }


    /**
     * Vérifier la disponibilité du professeur.
     */
    private function checkProfessorAvailability(array $data): void
    {
        if (empty($data['professor_id'])) {
            return;
        }

        $dayOfWeek = Carbon::parse($data['appointment_date'])->dayOfWeek;

        $isAvailable = Availability::query()
            ->where('professor_id', $data['professor_id'])
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->where('start_time', '<=', $data['start_time'])
            ->where('end_time', '>=', $data['end_time'])
            ->exists();

        if (!$isAvailable) {
            throw ValidationException::withMessages([
                'start_time' => 'Ce professeur n\'est pas disponible ce jour ou pendant cette période.',
            ]);
        }
    }


    /**
     * Vérifier les conflits de rendez-vous.
     */
    private function checkConflicts(
        array $data,
        ?int $appointmentId = null
    ): void {

        if (in_array($data['status'] ?? 'Pending', ['Refused', 'Cancelled'], true)) {
            return;
        }

        $startTime = $data['start_time'];
        $endTime = $data['end_time'];
        $date = $data['appointment_date'];

        $conflictQuery = Appointment::query()
            ->whereDate('appointment_date', $date)
            ->whereNotIn('status', ['Refused', 'Cancelled'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ($appointmentId) {
            $conflictQuery->where('id', '!=', $appointmentId);
        }

        // Vérifier le professeur
        if (!empty($data['professor_id'])) {

            $professorConflict = (clone $conflictQuery)
                ->where('professor_id', $data['professor_id'])
                ->exists();

            if ($professorConflict) {
                throw ValidationException::withMessages([
                    'professor_id' => 'Ce professeur a déjà un rendez-vous pendant cette période.',
                ]);
            }
        }

        // Vérifier le service administratif
        if (!empty($data['administrative_service_id'])) {

            $serviceConflict = (clone $conflictQuery)
                ->where(
                    'administrative_service_id',
                    $data['administrative_service_id']
                )
                ->exists();

            if ($serviceConflict) {
                throw ValidationException::withMessages([
                    'administrative_service_id' => 'Ce service administratif a déjà un rendez-vous pendant cette période.',
                ]);
            }
        }

        // Vérifier la salle
        if (!empty($data['room_id'])) {

            $roomConflict = (clone $conflictQuery)
                ->where('room_id', $data['room_id'])
                ->exists();

            if ($roomConflict) {
                throw ValidationException::withMessages([
                    'room_id' => 'Cette salle est déjà réservée pendant cette période.',
                ]);
            }
        }

        // Vérifier l'étudiant
        if (!empty($data['student_id'])) {

            $studentConflict = (clone $conflictQuery)
                ->where('student_id', $data['student_id'])
                ->exists();

            if ($studentConflict) {
                throw ValidationException::withMessages([
                    'student_id' => 'Cet étudiant a déjà un rendez-vous pendant cette période.',
                ]);
            }
        }
    }
}
