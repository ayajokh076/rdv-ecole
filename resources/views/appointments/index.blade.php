@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Gestion des rendez-vous')
@section('page-title', 'Gestion des rendez-vous')
@section('page-subtitle', 'Consultez et gérez les rendez-vous de votre établissement.')

@section('styles')
<style>
    .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 11px 15px;
        border-radius: 9px;
        border: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
        white-space: nowrap;
        text-decoration: none;
    }

    .btn-primary {
        background: #477C69;
        color: white;
    }

    .btn-primary:hover {
        background: #35664D;
    }

    .btn-pdf {
        background: #F8EEEE;
        color: #B45B5B;
    }

    .btn-pdf:hover,
    .btn-delete:hover {
        background: #F2DDDD;
    }

    .btn-edit {
        background: #E8F1EC;
        color: #477C69;
    }

    .btn-edit:hover {
        background: #DCEBE2;
    }

    .btn-delete {
        background: #F8EEEE;
        color: #B45B5B;
    }

    .alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 500;
    }

    .success {
        background: #E5F4EB;
        color: #327653;
    }

    .error {
        background: #FDEAEA;
        color: #B94B4B;
    }

    .filters {
        background: white;
        padding: 21px 23px;
        border: 1px solid #E8EEEA;
        border-radius: 13px;
        margin-bottom: 22px;
    }

    .filters-title {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 15px;
        color: #354B50;
    }

    .filters form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filters input,
    .filters select {
        flex: 1;
        min-width: 180px;
        padding: 12px;
        border: 1px solid #E2E9E4;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
        background: white;
        color: #354B50;
    }

    .filters input:focus,
    .filters select:focus {
        border-color: #477C69;
    }

    .table-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 13px;
        overflow: hidden;
    }

    .table-header {
        padding: 21px 23px;
        border-bottom: 1px solid #E8EEEA;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .table-header h2 {
        font-size: 16px;
        font-weight: 800;
        color: #354B50;
    }

    .table-header p {
        color: #87958E;
        font-size: 12px;
        margin-top: 5px;
    }

    .table-label {
        background: #E8F1EC;
        color: #477C69;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .table-container {
        padding: 15px 20px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    th {
        text-align: left;
        padding: 15px 12px;
        color: #87958E;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        background: #F7F9F7;
        font-weight: 700;
    }

    td {
        padding: 15px 12px;
        border-bottom: 1px solid #EFF2EF;
        font-size: 12px;
        color: #71817A;
        vertical-align: middle;
    }

    tbody tr:hover {
        background: #FCFDFC;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    .subject {
        font-weight: 700;
        color: #354B50;
    }

    .muted {
        color: #84928B;
    }

    .person-name {
        color: #354B50;
        font-weight: 600;
    }

    .service-name {
        color: #477C69;
        font-weight: 600;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pending {
        background: #FFF3E3;
        color: #B87912;
    }

    .accepted {
        background: #E8F5EC;
        color: #31744B;
    }

    .refused {
        background: #FFF0EE;
        color: #B74D43;
    }

    .cancelled {
        background: #EEF0F5;
        color: #737B91;
    }

    .completed {
        background: #E9F1F8;
        color: #557C9E;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .actions form {
        display: inline;
        margin: 0;
    }

    .empty {
        text-align: center;
        padding: 45px 15px;
        color: #91A098;
        font-size: 13px;
    }

    .pagination {
        padding: 15px 20px;
        border-top: 1px solid #EFF2EF;
    }

    .pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .pagination svg {
        width: 18px;
    }

    .pagination a,
    .pagination span {
        color: #477C69;
        text-decoration: none;
        font-size: 12px;
    }

    @media(max-width: 700px) {
        .header-actions {
            width: 100%;
        }

        .header-actions .btn {
            flex: 1;
        }

        .filters form {
            flex-direction: column;
            align-items: stretch;
        }

        .filters input,
        .filters select,
        .filters .btn {
            width: 100%;
        }

        .table-container {
            padding: 10px;
        }

        .table-header {
            padding: 17px;
        }

        .actions {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
@endsection

@section('content')

    {{-- ACTIONS --}}

    <div class="header-actions">

        <a
            href="{{ route('pdf.appointments', request()->only('status', 'date')) }}"
            class="btn btn-pdf"
        >
            ↓ Télécharger PDF
        </a>

        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            + Ajouter un rendez-vous
        </a>

    </div>

    {{-- ALERTS --}}

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTERS --}}

    <div class="filters">

        <h2 class="filters-title">Rechercher et filtrer</h2>

        <form action="{{ route('appointments.index') }}" method="GET">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Rechercher par sujet, étudiant ou professeur..."
            >

            <select name="status">

                <option value="">Tous les statuts</option>

                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>
                    En attente
                </option>

                <option value="Accepted" {{ request('status') === 'Accepted' ? 'selected' : '' }}>
                    Accepté
                </option>

                <option value="Refused" {{ request('status') === 'Refused' ? 'selected' : '' }}>
                    Refusé
                </option>

                <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>
                    Annulé
                </option>

                <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>
                    Terminé
                </option>

            </select>

            <button type="submit" class="btn btn-primary">
                Filtrer
            </button>

            <a href="{{ route('appointments.index') }}" class="btn btn-edit">
                Réinitialiser
            </a>

        </form>

    </div>

    {{-- APPOINTMENTS TABLE --}}

    <div class="table-card">

        <div class="table-header">

            <div>
                <h2>Liste des rendez-vous</h2>
                <p>Consultez les informations et gérez les rendez-vous.</p>
            </div>

            <span class="table-label">Gestion des RDV</span>

        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Sujet</th>
                        <th>Étudiant</th>
                        <th>Professeur / Service</th>
                        <th>Date</th>
                        <th>Horaire</th>
                        <th>Salle</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($appointments as $appointment)

                        <tr>

                            <td class="subject">
                                {{ $appointment->subject ?? '—' }}
                            </td>

                            <td>
                                <span class="person-name">
                                    {{ $appointment->student?->user?->name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                @if($appointment->professor)
                                    <span class="person-name">
                                        {{ $appointment->professor->user?->name ?? 'Professeur' }}
                                    </span>
                                @elseif($appointment->administrativeService)
                                    <span class="service-name">
                                        {{ $appointment->administrativeService->name }}
                                    </span>
                                @else
                                    <span class="muted">Non spécifié</span>
                                @endif
                            </td>

                            <td>
                                {{ $appointment->appointment_date
                                    ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y')
                                    : '—' }}
                            </td>

                            <td>
                                {{ $appointment->start_time ? substr($appointment->start_time, 0, 5) : '—' }}
                                -
                                {{ $appointment->end_time ? substr($appointment->end_time, 0, 5) : '—' }}
                            </td>

                            <td>
                                {{ $appointment->room?->name ?? '—' }}
                            </td>

                            <td>

                                @php
                                    $statusClasses = [
                                        'Pending' => 'pending',
                                        'Accepted' => 'accepted',
                                        'Refused' => 'refused',
                                        'Cancelled' => 'cancelled',
                                        'Completed' => 'completed',
                                    ];

                                    $statusLabels = [
                                        'Pending' => 'En attente',
                                        'Accepted' => 'Accepté',
                                        'Refused' => 'Refusé',
                                        'Cancelled' => 'Annulé',
                                        'Completed' => 'Terminé',
                                    ];
                                @endphp

                                <span class="status {{ $statusClasses[$appointment->status] ?? 'pending' }}">
                                    {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                                </span>

                            </td>

                            <td>

                                <div class="actions">

                                    <a
                                        href="{{ route('appointments.edit', $appointment) }}"
                                        class="btn btn-edit"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="{{ route('appointments.destroy', $appointment) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce rendez-vous ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Supprimer
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty">
                                Aucun rendez-vous trouvé.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $appointments->links() }}
        </div>

    </div>

@endsection
