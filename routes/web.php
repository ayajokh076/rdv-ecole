<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AdministrativeServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\ProfessorAvailabilityController;
use App\Http\Controllers\ProfessorAppointmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StudentAppointmentController;
use App\Http\Controllers\StudentProfessorController;
use App\Http\Controllers\StudentServiceController;
use App\Http\Controllers\SuperAdminUserController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\PdfController;


// Page d'accueil
Route::view('/', 'welcome')->name('welcome');


// Routes visiteurs
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.submit');

});


// Routes utilisateurs connectés
Route::middleware('auth')->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{notification}/read', [
        NotificationController::class,
        'markAsRead'
    ])->name('notifications.read');

    Route::patch('/notifications/read-all', [
        NotificationController::class,
        'markAllAsRead'
    ])->name('notifications.readAll');

    Route::delete('/notifications/{notification}', [
        NotificationController::class,
        'destroy'
    ])->name('notifications.destroy');


    // Espace étudiant
    Route::middleware('role:Etudiant')->group(function () {

        Route::get('/dashboard/etudiant', [
            DashboardController::class,
            'index'
        ])->name('dashboard.etudiant');

        Route::get('/mes-rendez-vous', [
            StudentAppointmentController::class,
            'index'
        ])->name('student.appointments.index');

        Route::get('/prendre-rendez-vous', [
            StudentAppointmentController::class,
            'create'
        ])->name('student.appointments.create');

        Route::post('/prendre-rendez-vous', [
            StudentAppointmentController::class,
            'store'
        ])->name('student.appointments.store');

        Route::patch('/mes-rendez-vous/{appointment}/annuler', [
            StudentAppointmentController::class,
            'cancel'
        ])->name('student.appointments.cancel');

        Route::get('/professeurs', [
            StudentProfessorController::class,
            'index'
        ])->name('student.professors.index');

        Route::get('/professeurs/{professor}', [
            StudentProfessorController::class,
            'show'
        ])->name('student.professors.show');

        Route::get('/services-administratifs', [
            StudentServiceController::class,
            'index'
        ])->name('student.services.index');

    });


    // Espace professeur
    Route::middleware('role:Professeur')->group(function () {

        Route::get('/dashboard/professeur', [
            DashboardController::class,
            'index'
        ])->name('dashboard.professeur');

        Route::get('/professeur/mes-rendez-vous', [
            ProfessorAppointmentController::class,
            'index'
        ])->name('professor.appointments.index');

        Route::patch('/professeur/mes-rendez-vous/{appointment}', [
            ProfessorAppointmentController::class,
            'update'
        ])->name('professor.appointments.update');

        Route::resource(
            'professor/availabilities',
            ProfessorAvailabilityController::class
        )
            ->except(['show'])
            ->names('professor.availabilities');

    });


    // Espace admin
    Route::middleware('role:Admin')->group(function () {

        Route::get('/dashboard/admin', [
            DashboardController::class,
            'index'
        ])->name('dashboard.admin');

    });


    // Espace super admin
    Route::middleware('role:Super Admin')->group(function () {

        Route::get('/dashboard/superadmin', [
            DashboardController::class,
            'index'
        ])->name('dashboard.superadmin');

        // Gestion des utilisateurs
        Route::resource('users', SuperAdminUserController::class)
            ->except(['show']);

        // Exportation PDF des utilisateurs
        Route::get('/pdf/users', [
            PdfController::class,
            'users'
        ])->name('pdf.users');

        // Historique des activités
        Route::get('/activity-logs', [
            ActivityLogController::class,
            'index'
        ])->name('activity-logs.index');

    });


    // Gestion Admin et Super Admin
    Route::middleware('role:Admin,Super Admin')->group(function () {

        // Calendrier
        Route::get('/calendar', [
            CalendarController::class,
            'index'
        ])->name('calendar.index');


        // Statistiques
        Route::get('/statistics', [
            StatisticsController::class,
            'index'
        ])->name('statistics.index');


        // Gestion des étudiants
        Route::resource('students', StudentController::class)
            ->except(['show']);


        // Gestion des professeurs
        Route::resource('professors', ProfessorController::class)
            ->except(['show']);


        // Gestion des salles
        Route::resource('rooms', RoomController::class)
            ->except(['show']);


        // Services administratifs
        Route::resource(
            'administrative-services',
            AdministrativeServiceController::class
        )->except(['show']);


        // Rendez-vous
        Route::resource('appointments', AppointmentController::class)
            ->except(['show']);


        // Disponibilités
        Route::resource('availabilities', AvailabilityController::class)
            ->except(['show']);


        // Exportations PDF
        Route::prefix('pdf')->name('pdf.')->group(function () {

            Route::get('/students', [
                PdfController::class,
                'students'
            ])->name('students');

            Route::get('/professors', [
                PdfController::class,
                'professors'
            ])->name('professors');

            Route::get('/appointments', [
                PdfController::class,
                'appointments'
            ])->name('appointments');

            Route::get('/availabilities', [
                PdfController::class,
                'availabilities'
            ])->name('availabilities');

            Route::get('/rooms', [
                PdfController::class,
                'rooms'
            ])->name('rooms');

            Route::get('/services', [
                PdfController::class,
                'services'
            ])->name('services');

            Route::get('/statistics', [
                PdfController::class,
                'statistics'
            ])->name('statistics');

        });

    });

});
