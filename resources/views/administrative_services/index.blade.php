@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Services administratifs')
@section('page-title', 'Services administratifs')
@section('page-subtitle', 'Gérez les différents services de votre établissement scolaire.')

@section('styles')
<style>
    .toolbar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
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

    .btn-edit {
        background: #E9F1F8;
        color: #557C9E;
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

    .search-card {
        background: white;
        padding: 20px;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        margin-bottom: 22px;
    }

    .search-title {
        font-size: 14px;
        font-weight: 800;
        color: #354B50;
        margin-bottom: 15px;
    }

    .search-form {
        display: flex;
        gap: 10px;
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
        min-width: 950px;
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

    .service-name {
        font-weight: 700;
        color: #354B50;
    }

    .description {
        color: #87958E;
        max-width: 220px;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .active-status {
        background: #E5F4EB;
        color: #327653;
    }

    .inactive-status {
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

    @media (max-width: 700px) {
        .toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .toolbar-actions {
            width: 100%;
        }

        .toolbar-actions .btn {
            flex: 1;
        }

        .search-form {
            flex-direction: column;
        }

        .search-form input {
            width: 100%;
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
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- TOOLBAR --}}

    <div class="toolbar">

        <div class="toolbar-actions">

            <a href="{{ route('pdf.services') }}" class="btn btn-pdf">
                ↓ Télécharger PDF
            </a>

            <a href="{{ route('administrative-services.create') }}" class="btn btn-primary">
                + Ajouter un service
            </a>

        </div>

    </div>

    {{-- SEARCH --}}

    <div class="search-card">

        <h2 class="search-title">Rechercher un service</h2>

        <form
            action="{{ route('administrative-services.index') }}"
            method="GET"
            class="search-form"
        >

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Rechercher par nom, localisation, email ou téléphone..."
            >

            <button type="submit" class="btn btn-search">
                Rechercher
            </button>

            <a
                href="{{ route('administrative-services.index') }}"
                class="btn btn-search"
            >
                Réinitialiser
            </a>

        </form>

    </div>

    {{-- TABLE --}}

    <div class="card">

        <div class="card-header">
            <h2>Liste des services administratifs ({{ $services->total() }})</h2>
            <p>Consultez les informations et le statut des services de votre établissement.</p>
        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Description</th>
                        <th>Localisation</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($services as $service)

                        <tr>

                            <td class="service-name">
                                {{ $service->name }}
                            </td>

                            <td class="description">
                                {{ $service->description ?: '—' }}
                            </td>

                            <td>
                                {{ $service->location ?: '—' }}
                            </td>

                            <td>
                                {{ $service->telephone ?: '—' }}
                            </td>

                            <td>
                                {{ $service->email ?: '—' }}
                            </td>

                            <td>
                                @if($service->is_active)
                                    <span class="status active-status">
                                        Actif
                                    </span>
                                @else
                                    <span class="status inactive-status">
                                        Inactif
                                    </span>
                                @endif
                            </td>

                            <td>

                                <div class="actions">

                                    <a
                                        href="{{ route('administrative-services.edit', $service) }}"
                                        class="action btn-edit"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="{{ route('administrative-services.destroy', $service) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce service ?');"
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
                            <td colspan="7" class="empty">
                                Aucun service administratif trouvé.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $services->links() }}
        </div>

    </div>

@endsection
