@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Disponibilités')
@section('page-title', 'Gestion des disponibilités')
@section('page-subtitle', 'Consultez et gérez les horaires de disponibilité des professeurs.')

@section('styles')
<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-heading h2 {
        font-size: 17px;
        font-weight: 800;
        color: #354B50;
    }

    .page-heading p {
        margin-top: 6px;
        color: #91A29A;
        font-size: 12px;
    }

    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 11px 16px;
        border-radius: 9px;
        text-decoration: none;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: none;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-primary {
        background: #477C69;
        color: white;
    }

    .btn-primary:hover {
        background: #386652;
    }

    .btn-pdf {
        background: #F8EEEE;
        color: #B45B5B;
    }

    .btn-pdf:hover,
    .btn-delete:hover {
        background: #F3E2E2;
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
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .success {
        background: #E5F4EB;
        color: #327653;
    }

    .error {
        background: #FDEAEA;
        color: #B94B4B;
    }

    .search-box {
        background: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 22px;
        border: 1px solid #E8EEEA;
    }

    .search-title {
        font-size: 14px;
        font-weight: 800;
        color: #354B50;
        margin-bottom: 14px;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-form input {
        flex: 1;
        min-width: 220px;
        padding: 12px 15px;
        border: 1px solid #E1E9E4;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
        color: #354B50;
        background: white;
    }

    .search-form input:focus {
        border-color: #477C69;
    }

    .table-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #E8EEEA;
    }

    .table-header {
        padding: 21px 23px;
        border-bottom: 1px solid #E8EEEA;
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

    .table-responsive {
        padding: 15px 20px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    th {
        padding: 15px 12px;
        text-align: left;
        color: #87958E;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        background: #F7F9F7;
    }

    td {
        padding: 16px 12px;
        border-bottom: 1px solid #EFF2EF;
        font-size: 12px;
        color: #71817A;
        vertical-align: middle;
    }

    tbody tr:hover {
        background: #FAFCFA;
    }

    tr:last-child td {
        border-bottom: none;
    }

    .professor {
        font-weight: 700;
        color: #354B50;
    }

    .day {
        background: #E8F1EC;
        color: #477C69;
        padding: 7px 11px;
        border-radius: 7px;
        font-weight: 700;
        display: inline-block;
    }

    .time {
        font-weight: 700;
        color: #354B50;
    }

    .status {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        display: inline-block;
    }

    .status-active {
        background: #E5F4EB;
        color: #327653;
    }

    .status-inactive {
        background: #F0F0F0;
        color: #777;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .actions form {
        margin: 0;
    }

    .actions .btn {
        padding: 8px 10px;
        font-size: 10px;
    }

    .empty {
        text-align: center;
        padding: 45px 15px;
        color: #98A69F;
    }

    .empty-icon {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .empty h3 {
        color: #354B50;
        margin-bottom: 8px;
        font-size: 15px;
    }

    .empty p {
        font-size: 12px;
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
        font-size: 12px;
    }

    @media (max-width: 700px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn {
            flex: 1;
        }

        .search-form {
            flex-direction: column;
        }

        .search-form input {
            width: 100%;
        }

        .search-form .btn {
            width: 100%;
        }

        .table-responsive {
            padding: 10px;
        }

        .table-header {
            padding: 17px;
        }
    }
</style>
@endsection

@section('content')

    {{-- PAGE HEADING --}}

    <div class="page-heading">
        <div>
            <h2>Disponibilités des professeurs</h2>
            <p>Consultez et gérez les horaires de disponibilité.</p>
        </div>

        <div class="header-actions">

            <a href="{{ route('pdf.availabilities') }}" class="btn btn-pdf">
                ↓ Télécharger PDF
            </a>

            <a href="{{ route('availabilities.create') }}" class="btn btn-primary">
                + Ajouter une disponibilité
            </a>

        </div>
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

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- SEARCH --}}

    <div class="search-box">

        <h2 class="search-title">Rechercher une disponibilité</h2>

        <form
            action="{{ route('availabilities.index') }}"
            method="GET"
            class="search-form"
        >

            <input
                type="text"
                name="search"
                placeholder="Rechercher un professeur..."
                value="{{ $search }}"
            >

            <button type="submit" class="btn btn-primary">
                Rechercher
            </button>

            <a href="{{ route('availabilities.index') }}" class="btn btn-edit">
                Réinitialiser
            </a>

        </form>

    </div>

    {{-- TABLE --}}

    <div class="table-card">

        <div class="table-header">
            <h2>Liste des disponibilités</h2>
            <p>Consultez les horaires et les statuts des disponibilités.</p>
        </div>

        <div class="table-responsive">

            <table>

                <thead>
                    <tr>
                        <th>Professeur</th>
                        <th>Jour</th>
                        <th>Heure de début</th>
                        <th>Heure de fin</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($availabilities as $availability)

                        <tr>

                            <td class="professor">
                                {{ $availability->professor->user->name ?? 'Non disponible' }}
                            </td>

                            <td>
                                @php
                                    $days = [
                                        0 => 'Dimanche',
                                        1 => 'Lundi',
                                        2 => 'Mardi',
                                        3 => 'Mercredi',
                                        4 => 'Jeudi',
                                        5 => 'Vendredi',
                                        6 => 'Samedi'
                                    ];
                                @endphp

                                <span class="day">
                                    {{ $days[$availability->day_of_week] ?? 'Inconnu' }}
                                </span>
                            </td>

                            <td class="time">
                                {{ \Carbon\Carbon::parse($availability->start_time)->format('H:i') }}
                            </td>

                            <td class="time">
                                {{ \Carbon\Carbon::parse($availability->end_time)->format('H:i') }}
                            </td>

                            <td>
                                @if($availability->is_active)
                                    <span class="status status-active">
                                        Active
                                    </span>
                                @else
                                    <span class="status status-inactive">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="{{ route('availabilities.edit', $availability) }}"
                                        class="btn btn-edit"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="{{ route('availabilities.destroy', $availability) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette disponibilité ?')"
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
                            <td colspan="6">
                                <div class="empty">
                                    <div class="empty-icon">📅</div>
                                    <h3>Aucune disponibilité trouvée</h3>
                                    <p>Ajoutez une disponibilité pour commencer.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $availabilities->links() }}
        </div>

    </div>

@endsection
