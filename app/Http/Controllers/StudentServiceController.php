<?php

namespace App\Http\Controllers;

use App\Models\AdministrativeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentServiceController extends Controller
{
    public function index(Request $request): View
    {
        $query = AdministrativeService::where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($serviceQuery) use ($search) {
                $serviceQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $services = $query->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('students.services.index', compact('services'));
    }
}
