@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Gestion des étudiants')

@section('page-title', 'Gestion des étudiants')

@section('page-subtitle', 'Gestion et suivi des comptes étudiants.')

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
        text-decoration: none;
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
        background: white;
    }

    .search-form input:focus {
        border-color: #477C69;
    }

    .students-card {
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
        width: 100%;
        overflow-x: auto;
    }

    .students-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .students-table th,
    .students-table td {
        text-align: left;
        padding: 16px 19px;
        border-bottom: 1px solid #EDF0ED;
        font-size: 12px;
        vertical-align: middle;
    }

    .students-table th {
        background: #F8FAF8;
        color: #829194;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .students-table td {
        color: #53676B;
    }

    .students-table tbody tr:hover {
        background: #FAFCFA;
    }

    .students-table tbody tr:last-child td {
        border-bottom: none;
    }

    .student-name {
        font-weight: 700;
        color: #354B50;
    }

    .student-email {
        color: #91A29A;
        font-size: 11px;
        margin-top: 4px;
    }

    .badge-level {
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

{{-- PAGE HEADING --}}

<div class="page-heading">

    <div>
        <h1>Gestion des étudiants</h1>
        <p>Consultez et gérez les comptes des étudiants.</p>
    </div>

    <div class="heading-actions">

        <a href="{{ route('pdf.students') }}" class="btn btn-pdf">
            ↓ Télécharger PDF
        </a>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Ajouter un étudiant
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
        Rechercher un étudiant
    </h2>

    <form action="{{ route('students.index') }}" method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Rechercher par nom, email, matricule ou filière..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn btn-primary">
            Rechercher
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-search">
            Réinitialiser
        </a>

    </form>

</div>

{{-- STUDENTS TABLE --}}

<div class="students-card">

    <div class="card-header">
        <h2>Liste des étudiants</h2>
        <p>Consultez les informations des étudiants de votre établissement.</p>
    </div>

    <div class="table-container">

        <table class="students-table">

            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Matricule</th>
                    <th>Filière</th>
                    <th>Niveau</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($students as $student)

                    <tr>

                        <td>
                            <div class="student-name">
                                {{ $student->user->name ?? 'Utilisateur supprimé' }}
                            </div>

                            <div class="student-email">
                                {{ $student->user->email ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $student->matricule ?? '-' }}
                        </td>

                        <td>
                            {{ $student->filiere ?? '-' }}
                        </td>

                        <td>
                            <span class="badge-level">
                                {{ $student->niveau ?? '-' }}
                            </span>
                        </td>

                        <td>
                            {{ $student->telephone ?? '-' }}
                        </td>

                        <td>

                            <div class="actions">

                                <a
                                    href="{{ route('students.edit', $student) }}"
                                    class="action edit"
                                >
                                    Modifier
                                </a>

                                <form
                                    action="{{ route('students.destroy', $student) }}"
                                    method="POST"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')"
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
                        <td colspan="6">
                            <div class="empty">
                                <div class="empty-icon">♙</div>
                                <h3>Aucun étudiant trouvé</h3>
                                <p>Aucun étudiant ne correspond à votre recherche.</p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $students->links() }}
    </div>

</div>

@endsection
