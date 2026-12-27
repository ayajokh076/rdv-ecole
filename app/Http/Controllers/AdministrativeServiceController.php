<?php

namespace App\Http\Controllers;

use App\Models\AdministrativeService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class AdministrativeServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $services = AdministrativeService::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('telephone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('administrative_services.index', compact(
            'services',
            'search'
        ));
    }

    public function create(): View
    {
        return view('administrative_services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {

            $service = AdministrativeService::create($validated);

            ActivityLogger::log(
                'Création',
                'Création du service administratif : ' . $service->name,
                $service,
                null,
                $service->only([
                    'name',
                    'description',
                    'location',
                    'telephone',
                    'email',
                    'is_active',
                ])
            );
        });

        return redirect()
            ->route('administrative-services.index')
            ->with('success', 'Service administratif ajouté avec succès.');
    }

    public function edit(AdministrativeService $administrativeService): View
    {
        return view('administrative_services.edit', compact(
            'administrativeService'
        ));
    }

    public function update(
        Request $request,
        AdministrativeService $administrativeService
    ): RedirectResponse {

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $oldValues = $administrativeService->only([
            'name',
            'description',
            'location',
            'telephone',
            'email',
            'is_active',
        ]);

        DB::transaction(function () use (
            $administrativeService,
            $validated,
            $oldValues
        ) {

            $administrativeService->update($validated);

            ActivityLogger::log(
                'Modification',
                'Modification du service administratif : ' . $administrativeService->name,
                $administrativeService,
                $oldValues,
                $administrativeService->only([
                    'name',
                    'description',
                    'location',
                    'telephone',
                    'email',
                    'is_active',
                ])
            );
        });

        return redirect()
            ->route('administrative-services.index')
            ->with('success', 'Service administratif modifié avec succès.');
    }

    public function destroy(
        AdministrativeService $administrativeService
    ): RedirectResponse {

        if ($administrativeService->appointments()->exists()) {
            return redirect()
                ->route('administrative-services.index')
                ->with(
                    'error',
                    'Impossible de supprimer ce service car il est lié à des rendez-vous.'
                );
        }

        $oldValues = $administrativeService->only([
            'name',
            'description',
            'location',
            'telephone',
            'email',
            'is_active',
        ]);

        $description = 'Suppression du service administratif : '
            . $administrativeService->name;

        DB::transaction(function () use (
            $administrativeService,
            $oldValues,
            $description
        ) {

            ActivityLogger::log(
                'Suppression',
                $description,
                $administrativeService,
                $oldValues,
                null
            );

            $administrativeService->delete();
        });

        return redirect()
            ->route('administrative-services.index')
            ->with('success', 'Service administratif supprimé avec succès.');
    }
}
