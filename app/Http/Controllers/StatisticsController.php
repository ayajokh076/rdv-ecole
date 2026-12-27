<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Professor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->input('year', now()->year);

        if ($year < 2020 || $year > 2100) {
            $year = now()->year;
        }

        // Statistiques générales
        $totalStudents = Student::count();

        $totalProfessors = Professor::count();

        $totalAppointments = Appointment::count();

        $pendingAppointments = Appointment::where('status', 'Pending')->count();

        $acceptedAppointments = Appointment::where('status', 'Accepted')->count();

        $refusedAppointments = Appointment::where('status', 'Refused')->count();

        $cancelledAppointments = Appointment::where('status', 'Cancelled')->count();

        $completedAppointments = Appointment::where('status', 'Completed')->count();


        // Pourcentage des rendez-vous acceptés
        $acceptedPercentage = $totalAppointments > 0
            ? round(($acceptedAppointments / $totalAppointments) * 100, 1)
            : 0;

        // Pourcentage des rendez-vous refusés
        $refusedPercentage = $totalAppointments > 0
            ? round(($refusedAppointments / $totalAppointments) * 100, 1)
            : 0;


        // Rendez-vous par mois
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

        $monthlyLabels = [];
        $monthlyData = [];

        foreach ($months as $number => $monthName) {
            $monthlyLabels[] = $monthName;

            $monthlyData[] = (int) (
                $monthlyResults->get($number)->total ?? 0
            );
        }


        // Répartition par statut
        $statusLabels = [
            'En attente',
            'Acceptés',
            'Refusés',
            'Annulés',
            'Terminés',
        ];

        $statusData = [
            $pendingAppointments,
            $acceptedAppointments,
            $refusedAppointments,
            $cancelledAppointments,
            $completedAppointments,
        ];


        // Rendez-vous récents
        $recentAppointments = Appointment::with([
            'student.user',
            'professor.user',
            'administrativeService',
        ])
            ->latest('appointment_date')
            ->latest('start_time')
            ->take(8)
            ->get();


        return view('statistics.index', compact(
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
            'monthlyLabels',
            'monthlyData',
            'statusLabels',
            'statusData',
            'recentAppointments'
        ));
    }
}
