<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Professor;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Room;
use App\Models\AdministrativeService;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PdfController extends Controller
{
    /**
     * Exporter la liste des étudiants.
     */
    public function students(): Response
    {
        $students = Student::with('user')
            ->orderBy('id', 'desc')
            ->get();

        $pdf = Pdf::loadView('pdf.students', compact('students'));

        return $pdf->download('liste-etudiants.pdf');
    }

    /**
     * Exporter la liste des professeurs.
     */
    public function professors(): Response
    {
        $professors = Professor::with('user')
            ->orderBy('id', 'desc')
            ->get();

        $pdf = Pdf::loadView('pdf.professors', compact('professors'));

        return $pdf->download('liste-professeurs.pdf');
    }

    /**
     * Exporter la liste des rendez-vous.
     */
    public function appointments(Request $request): Response
    {
        $query = Appointment::with([
            'student.user',
            'professor.user',
            'administrativeService',
            'room',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        $appointments = $query
            ->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        $pdf = Pdf::loadView('pdf.appointments', compact('appointments'));

        return $pdf->download('liste-rendez-vous.pdf');
    }

    /**
     * Exporter la liste des disponibilités.
     */
    public function availabilities(): Response
    {
        $availabilities = Availability::with('professor.user')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $pdf = Pdf::loadView('pdf.availabilities', compact('availabilities'));

        return $pdf->download('liste-disponibilites.pdf');
    }

    /**
     * Exporter la liste des salles.
     */
    public function rooms(): Response
    {
        $rooms = Room::orderBy('name')->get();

        $pdf = Pdf::loadView('pdf.rooms', compact('rooms'));

        return $pdf->download('liste-salles.pdf');
    }

    /**
     * Exporter la liste des services administratifs.
     */
    public function services(): Response
    {
        $services = AdministrativeService::orderBy('name')->get();

        $pdf = Pdf::loadView('pdf.services', compact('services'));

        return $pdf->download('liste-services-administratifs.pdf');
    }

    /**
     * Exporter les statistiques de l'établissement.
     */
    public function statistics(Request $request): Response
    {
        $year = (int) $request->input('year', now()->year);

        if ($year < 2020 || $year > 2100) {
            $year = now()->year;
        }

        $totalStudents = Student::count();
        $totalProfessors = Professor::count();
        $totalAppointments = Appointment::count();

        $pendingAppointments = Appointment::where('status', 'Pending')->count();
        $acceptedAppointments = Appointment::where('status', 'Accepted')->count();
        $refusedAppointments = Appointment::where('status', 'Refused')->count();
        $cancelledAppointments = Appointment::where('status', 'Cancelled')->count();
        $completedAppointments = Appointment::where('status', 'Completed')->count();

        $acceptedPercentage = $totalAppointments > 0
            ? round(($acceptedAppointments / $totalAppointments) * 100, 1)
            : 0;

        $refusedPercentage = $totalAppointments > 0
            ? round(($refusedAppointments / $totalAppointments) * 100, 1)
            : 0;

        $monthlyResults = Appointment::select(
                DB::raw('MONTH(appointment_date) as month_number'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('appointment_date', $year)
            ->groupBy(DB::raw('MONTH(appointment_date)'))
            ->orderBy('month_number')
            ->get()
            ->keyBy('month_number');

        $months = [
            1 => 'Janvier',
            2 => 'Février',
            3 => 'Mars',
            4 => 'Avril',
            5 => 'Mai',
            6 => 'Juin',
            7 => 'Juillet',
            8 => 'Août',
            9 => 'Septembre',
            10 => 'Octobre',
            11 => 'Novembre',
            12 => 'Décembre',
        ];

        $monthlyStatistics = [];

        foreach ($months as $number => $monthName) {
            $monthlyStatistics[] = [
                'month' => $monthName,
                'total' => (int) (
                    $monthlyResults->get($number)->total ?? 0
                ),
            ];
        }

        $pdf = Pdf::loadView('pdf.statistics', compact(
            'year',
            'totalStudents',
            'totalProfessors',
            'totalAppointments',
            'pendingAppointments',
            'acceptedAppointments',
            'refusedAppointments',
            'cancelledAppointments',
            'completedAppointments',
            'acceptedPercentage',
            'refusedPercentage',
            'monthlyStatistics'
        ));

        return $pdf->download('statistiques-rdv-ecole-' . $year . '.pdf');
    }

    /**
     * Exporter la liste des utilisateurs administratifs.
     */
    public function users(): Response
    {
        $users = User::with('role')
            ->whereHas('role', function ($query) {
                $query->whereIn('name', [
                    'Admin',
                    'Super Admin',
                ]);
            })
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('pdf.users', compact('users'));

        return $pdf->download('liste-utilisateurs.pdf');
    }
}
