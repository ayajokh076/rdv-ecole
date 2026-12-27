@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Gestion des professeurs')
@section('page-title', 'Gestion des professeurs')
@section('page-subtitle', 'Consultez et gérez les comptes des professeurs.')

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

    .page-heading h1 {
        font-size: 25px;
        font-weight: 800;
        color: #354B50;
    }

    .page-heading p {
        color: #91A29A;
        font-size: 13px;
        margin-top: 7px;
    }

    .heading-actions {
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
        font-family: inherit;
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
        background: #365F50;
    }

    .btn-pdf {
        background: #FCE8E7;
        color: #B94C47;
    }

    .btn-pdf:hover,
    .action.delete:hover {
        background: #F7D8D6;
    }

    .btn-search {
        background: #E8F1EC;
        color: #477C69;
    }

    .btn-search:hover,
    .action.edit:hover {
        background: #D8E9DF;
    }

    .alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .success {
        background: #E1EEE8;
        color: #35634F;
    }

    .error {
        background: #FCE8E7;
        color: #A33F3A;
    }

    .search-card {
        background: white;
        padding: 20px;
        border: 1px solid #E8EEEA;
        border-radius: 13px;
        margin-bottom: 20px;
    }

    .search-title {
        font-size: 15px;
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
        min-width: 220px;
        padding: 11px 14px;
        border: 1px solid #E1E7E3;
        border-radius: 8px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: #354B50;
    }

    .search-form input:focus {
        border-color: #477C69;
    }

    .professors-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 13px;
        overflow: hidden;
    }

    .card-header {
        padding: 21px 24px;
        border-bottom: 1px solid #EDF0ED;
    }

    .card-header h2 {
        font-size: 16px;
        font-weight: 800;
        color: #354B50;
    }

    .card-header p {
        color: #91A29A;
        font-size: 12px;
        margin-top: 5px;
    }

    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    th, td {
        text-align: left;
        padding: 16px 19px;
        border-bottom: 1px solid #EDF0ED;
        font-size: 12px;
        vertical-align: middle;
    }

    th {
        background: #F8FAF8;
        color: #829194;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    td {
        color: #53676B;
    }

    tbody tr:hover {
        background: #FAFCFA;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    .professor-name {
        font-weight: 700;
        color: #354B50;
    }

    .professor-email {
        color: #91A29A;
        font-size: 11px;
        margin-top: 4px;
    }

    .department-badge {
        display: inline-block;
        background: #E8F1EC;
        color: #477C69;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .actions form {
        margin: 0;
    }

    .action {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 8px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        font-family: inherit;
        white-space: nowrap;
        text-decoration: none;
    }

    .action.edit {
        background: #E8F1EC;
        color: #477C69;
    }

    .action.delete {
        background: #FCE8E7;
        color: #B94C47;
    }

    .empty {
        text-align: center;
        padding: 55px 20px;
        color: #89968F;
        font-size: 13px;
    }

    .empty-icon {
        font-size: 35px;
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
        padding: 20px 24px;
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

    @media (max-width: 600px) {
        .page-heading {
            align-items: flex-start;
        }

        .page-heading h1 {
            font-size: 21px;
        }

        .heading-actions {
            width: 100%;
        }

        .heading-actions .btn {
            flex: 1;
            text-align: center;
        }

        .search-form {
            flex-direction: column;
        }

        .search-form input,
        .search-form .btn {
            width: 100%;
        }

        .card-header {
            padding: 17px;
        }

        .actions {
            flex-wrap: wrap;
        }
    }
</style>
@endsection

@section('content')

    <div class="page-heading">

        <div>
            <h1>Gestion des professeurs</h1>
            <p>Consultez et gérez les comptes des professeurs.</p>
        </div>

        <div class="heading-actions">

            <a href="{{ route('pdf.professors') }}" class="btn btn-pdf">
                ↓ Télécharger PDF
            </a>

            <a href="{{ route('professors.create') }}" class="btn btn-primary">
                + Ajouter un professeur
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

    <div class="search-card">

        <h2 class="search-title">
            Rechercher un professeur
        </h2>

        <form action="{{ route('professors.index') }}" method="GET" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="Rechercher par nom, email, matricule, spécialité..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn btn-primary">
                Rechercher
            </button>

            <a href="{{ route('professors.index') }}" class="btn btn-search">
                Réinitialiser
            </a>

        </form>

    </div>

    {{-- TABLE --}}

    <div class="professors-card">

        <div class="card-header">
            <h2>Liste des professeurs</h2>
            <p>Consultez les informations des professeurs de votre établissement.</p>
        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Professeur</th>
                        <th>Matricule</th>
                        <th>Spécialité</th>
                        <th>Département</th>
                        <th>Téléphone</th>
                        <th>Bureau</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($professors as $professor)

                        <tr>

                            <td>
                                <div class="professor-name">
                                    {{ $professor->user->name ?? 'Utilisateur supprimé' }}
                                </div>

                                <div class="professor-email">
                                    {{ $professor->user->email ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $professor->matricule ?? '-' }}
                            </td>

                            <td>
                                {{ $professor->specialite ?? '-' }}
                            </td>

                            <td>
                                <span class="department-badge">
                                    {{ $professor->departement ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $professor->telephone ?? '-' }}
                            </td>

                            <td>
                                {{ $professor->bureau ?? '-' }}
                            </td>

                            <td>

                                <div class="actions">

                                    <a
                                        href="{{ route('professors.edit', $professor) }}"
                                        class="action edit"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="{{ route('professors.destroy', $professor) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce professeur ?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action delete">
                                            Supprimer
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <div class="empty-icon">♧</div>
                                    <h3>Aucun professeur trouvé</h3>
                                    <p>Aucun professeur ne correspond à votre recherche.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $professors->links() }}
        </div>

    </div>

@endsection
