<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Professor;
use App\Models\Appointment;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $role = $user->role?->name;

        $totalStudents = 0;
        $totalProfessors = 0;
        $totalAppointments = 0;
        $pendingAppointments = 0;

        $students = collect();

        $recentAppointments = collect();
        $recentActivities = collect();

        $unreadNotifications = Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        $recentNotifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        switch ($role) {

            case 'Etudiant':

                $student = $user->student;

                $totalAppointments = $student
                    ? $student->appointments()->count()
                    : 0;

                $pendingAppointments = $student
                    ? $student->appointments()
                        ->where('status', 'Pending')
                        ->count()
                    : 0;

                $recentAppointments = $student
                    ? $student->appointments()
                        ->with([
                            'professor.user',
                            'administrativeService'
                        ])
                        ->latest('appointment_date')
                        ->take(5)
                        ->get()
                    : collect();

                $view = 'dashboards.etudiant';

                break;

            case 'Professeur':

                $professor = $user->professor;

                $totalAppointments = $professor
                    ? $professor->appointments()->count()
                    : 0;

                $pendingAppointments = $professor
                    ? $professor->appointments()
                        ->where('status', 'Pending')
                        ->count()
                    : 0;

                $totalStudents = $professor
                    ? $professor->appointments()
                        ->distinct()
                        ->count('student_id')
                    : 0;

                $recentAppointments = $professor
                    ? $professor->appointments()
                        ->with('student.user')
                        ->latest('appointment_date')
                        ->take(5)
                        ->get()
                    : collect();

                $view = 'dashboards.professeur';

                break;

            case 'Admin':

            case 'Super Admin':

                $totalStudents = Student::count();

                $totalProfessors = Professor::count();

                $totalAppointments = Appointment::count();

                $pendingAppointments = Appointment::where(
                    'status',
                    'Pending'
                )->count();

                $students = Student::with('user')
                    ->latest()
                    ->paginate(5);

                $recentAppointments = Appointment::with([
                    'student.user',
                    'professor.user',
                    'administrativeService'
                ])
                    ->latest('appointment_date')
                    ->take(5)
                    ->get();

                if ($role === 'Super Admin') {

                    $recentActivities = ActivityLog::with('user')
                        ->latest()
                        ->take(5)
                        ->get();

                }

                $view = $role === 'Admin'
                    ? 'dashboards.admin'
                    : 'dashboards.superadmin';

                break;

            default:

                abort(403);
        }

        return view($view, compact(
            'user',
            'totalStudents',
            'totalProfessors',
            'totalAppointments',
            'pendingAppointments',
            'students',
            'recentAppointments',
            'recentActivities',
            'unreadNotifications',
            'recentNotifications'
        ));
    }
}
