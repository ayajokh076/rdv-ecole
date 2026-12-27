<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $view = $request->input('view', 'month');

        if (!in_array($view, ['day', 'week', 'month'], true)) {
            $view = 'month';
        }

        try {
            $date = $request->filled('date')
                ? Carbon::parse($request->input('date'))
                : Carbon::today();
        } catch (\Exception $e) {
            $date = Carbon::today();
        }

        $startDate = $date->copy();
        $endDate = $date->copy();

        if ($view === 'day') {
            $startDate->startOfDay();
            $endDate->endOfDay();
        } elseif ($view === 'week') {
            $startDate->startOfWeek(Carbon::MONDAY);
            $endDate->endOfWeek(Carbon::SUNDAY);
        } else {
            $startDate->startOfMonth();
            $endDate->endOfMonth();
        }

        $query = Appointment::with([
            'student.user',
            'professor.user',
            'administrativeService',
            'room',
        ])->whereBetween('appointment_date', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $appointments = $query
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();

        $previousDate = $date->copy();
        $nextDate = $date->copy();

        if ($view === 'day') {
            $previousDate->subDay();
            $nextDate->addDay();
        } elseif ($view === 'week') {
            $previousDate->subWeek();
            $nextDate->addWeek();
        } else {
            $previousDate->subMonth();
            $nextDate->addMonth();
        }

        return view('calendar.index', compact(
            'view',
            'date',
            'startDate',
            'endDate',
            'appointments',
            'previousDate',
            'nextDate'
        ));
    }
}
