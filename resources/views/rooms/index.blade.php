@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Gestion des salles')
@section('page-title', 'Gestion des salles')
@section('page-subtitle', "Consultez et gérez les salles et les bureaux de l'établissement.")

@section('styles')
<style>
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex: 1;
        max-width: 650px;
        flex-wrap: wrap;
    }

    .search-form input {
        flex: 1;
        min-width: 200px;
        padding: 12px 15px;
        border: 1px solid #E1E9E4;
        border-radius: 9px;
        outline: none;
        font-size: 12px;
        color: #354B50;
        background: white;
    }

    .search-form input:focus {
        border-color: #477C69;
    }

    .toolbar-actions {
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
        font-size: 12px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
        text-decoration: none;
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

    .btn-pdf:hover {
        background: #F3E2E2;
    }

    .btn-search {
        background: #E8F1EC;
        color: #477C69;
    }

    .btn-search:hover {
        background: #DCEBE2;
    }

    .success {
        background: #E5F4EB;
        color: #327653;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .error-message {
        background: #FDEAEA;
        color: #B94B4B;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        overflow: hidden;
    }

    .card-header {
        padding: 21px 23px;
        border-bottom: 1px solid #E8EEEA;
    }

    .card-header h2 {
        font-size: 16px;
        font-weight: 800;
        color: #354B50;
    }

    .card-header p {
        color: #87958E;
        font-size: 12px;
        margin-top: 5px;
    }

    .table-container {
        padding: 15px 20px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    th {
        text-align: left;
        padding: 15px 12px;
        color: #87958E;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        background: #F7F9F7;
    }

    td {
        padding: 16px 12px;
        font-size: 12px;
        border-bottom: 1px solid #EFF2EF;
        vertical-align: middle;
        color: #71817A;
    }

    tr:last-child td {
        border-bottom: none;
    }

    .room-name {
        font-weight: 700;
        color: #354B50;
    }

    .badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .available {
        background: #E5F4EB;
        color: #327653;
    }

    .unavailable {
        background: #FDEAEA;
        color: #B94B4B;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .actions form {
        display: inline;
    }

    .action {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        text-decoration: none;
    }

    .btn-edit {
        background: #E9F1F8;
        color: #557C9E;
    }

    .btn-delete {
        background: #F8EEEE;
        color: #B45B5B;
    }

    .empty {
        text-align: center;
        padding: 45px 15px;
        color: #98A69F;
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
        font-size: 12px;
    }

    @media (max-width: 700px) {
        .toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .search-form {
            flex-direction: column;
            max-width: 100%;
        }

        .search-form input {
            width: 100%;
        }

        .toolbar-actions {
            width: 100%;
        }

        .toolbar-actions .btn {
            flex: 1;
        }

        .table-container {
            padding: 10px;
        }

        .card-header {
            padding: 17px;
        }
    }
</style>
@endsection

@section('content')

    {{-- ALERTS --}}

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            Une erreur est survenue. Veuillez vérifier les informations.
        </div>
    @endif

    {{-- TOOLBAR --}}

    <div class="toolbar">

        <form action="{{ route('rooms.index') }}" method="GET" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="Rechercher par nom, numéro ou type..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn btn-search">
                Rechercher
            </button>

            <a href="{{ route('rooms.index') }}" class="btn btn-search">
                Réinitialiser
            </a>

        </form>

        <div class="toolbar-actions">

            <a href="{{ route('pdf.rooms') }}" class="btn btn-pdf">
                ↓ Télécharger PDF
            </a>

            <a href="{{ route('rooms.create') }}" class="btn btn-primary">
                + Ajouter une salle
            </a>

        </div>

    </div>

    {{-- TABLE --}}

    <div class="card">

        <div class="card-header">
            <h2>Liste des salles ({{ $rooms->total() }})</h2>
            <p>Consultez les informations et la disponibilité des salles.</p>
        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Numéro</th>
                        <th>Type</th>
                        <th>Capacité</th>
                        <th>Disponibilité</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rooms as $room)

                        <tr>

                            <td class="room-name">
                                {{ $room->name }}
                            </td>

                            <td>
                                {{ $room->room_number }}
                            </td>

                            <td>
                                {{ $room->type }}
                            </td>

                            <td>
                                {{ $room->capacity }} personne(s)
                            </td>

                            <td>
                                @if($room->is_available)
                                    <span class="badge available">
                                        Disponible
                                    </span>
                                @else
                                    <span class="badge unavailable">
                                        Indisponible
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="{{ route('rooms.edit', $room) }}"
                                        class="action btn-edit"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="{{ route('rooms.destroy', $room) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette salle ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action btn-delete">
                                            Supprimer
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Aucune salle trouvée.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $rooms->links() }}
        </div>

    </div>

@endsection
