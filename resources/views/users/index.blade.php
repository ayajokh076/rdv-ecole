@extends('layouts.superadmin')

@section('title', 'Gestion des utilisateurs')

@section('page-title', 'Gestion des utilisateurs')

@section('page-subtitle', 'Gestion des comptes et des accès de la plateforme.')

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
    .btn-delete:hover {
        background: #F7D8D6;
    }

    .btn-search {
        background: #E8F1EC;
        color: #477C69;
        text-decoration: none;
    }

    .btn-search:hover,
    .btn-edit:hover {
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

    .filters {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filters input,
    .filters select {
        padding: 11px 14px;
        border: 1px solid #E1E7E3;
        border-radius: 8px;
        outline: none;
        background: white;
        font-family: inherit;
        font-size: 13px;
        color: #354B50;
    }

    .filters input {
        flex: 1;
        min-width: 220px;
    }

    .filters select {
        min-width: 180px;
    }

    .filters input:focus,
    .filters select:focus {
        border-color: #477C69;
    }

    .users-card {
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

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .users-table th,
    .users-table td {
        text-align: left;
        padding: 16px 19px;
        border-bottom: 1px solid #EDF0ED;
        font-size: 12px;
        vertical-align: middle;
    }

    .users-table th {
        background: #F8FAF8;
        color: #829194;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .users-table td {
        color: #53676B;
    }

    .users-table tbody tr:hover {
        background: #FAFCFA;
    }

    .users-table tbody tr:last-child td {
        border-bottom: none;
    }

    .user-name-table {
        font-weight: 700;
        color: #354B50;
    }

    .user-email {
        color: #91A29A;
        font-size: 11px;
        margin-top: 4px;
    }

    .role {
        display: inline-block;
        background: #E8F1EC;
        color: #477C69;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .role-super {
        background: #F2EAF8;
        color: #8751A5;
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

    .action.edit:hover {
        background: #D8E9DF;
    }

    .action.delete {
        background: #FCE8E7;
        color: #B94C47;
    }

    .action.delete:hover {
        background: #F7D8D6;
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

        .filters {
            flex-direction: column;
        }

        .filters input,
        .filters select,
        .filters .btn {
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
        <h1>Gestion des utilisateurs</h1>
        <p>Consultez et gérez les comptes de la plateforme.</p>
    </div>

    <div class="heading-actions">

        <a href="{{ route('pdf.users') }}" class="btn btn-pdf">
            ↓ Télécharger PDF
        </a>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Ajouter un utilisateur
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

{{-- SEARCH AND FILTERS --}}

<div class="search-card">

    <h2 class="search-title">
        Rechercher un utilisateur
    </h2>

    <form action="{{ route('users.index') }}" method="GET" class="filters">

        <input
            type="text"
            name="search"
            placeholder="Rechercher par nom ou email..."
            value="{{ request('search') }}"
        >

        <select name="role_id">

            <option value="">Tous les rôles</option>

            @foreach($roles as $role)
                <option
                    value="{{ $role->id }}"
                    {{ request('role_id') == $role->id ? 'selected' : '' }}
                >
                    {{ $role->name }}
                </option>
            @endforeach

        </select>

        <button type="submit" class="btn btn-primary">
            Rechercher
        </button>

        <a href="{{ route('users.index') }}" class="btn btn-search">
            Réinitialiser
        </a>

    </form>

</div>

{{-- USERS TABLE --}}

<div class="users-card">

    <div class="card-header">
        <h2>Liste des utilisateurs</h2>
        <p>Consultez les informations des utilisateurs de votre plateforme.</p>
    </div>

    <div class="table-wrapper">

        <table class="users-table">

            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Date de création</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $user)

                    <tr>

                        <td>
                            <div class="user-name-table">
                                {{ $user->name }}
                            </div>
                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td>

                            @if($user->role?->name === 'Super Admin')
                                <span class="role role-super">
                                    Super Admin
                                </span>
                            @elseif($user->role)
                                <span class="role">
                                    {{ $user->role->name }}
                                </span>
                            @else
                                <span class="role">
                                    Sans rôle
                                </span>
                            @endif

                        </td>

                        <td>
                            {{ $user->created_at?->format('d/m/Y') }}
                        </td>

                        <td>

                            <div class="actions">

                                <a
                                    href="{{ route('users.edit', $user) }}"
                                    class="action edit"
                                >
                                    Modifier
                                </a>

                                @if($user->id !== auth()->id())

                                    <form
                                        action="{{ route('users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action delete">
                                            Supprimer
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            <div class="empty">
                                <div class="empty-icon">♙</div>
                                <h3>Aucun utilisateur trouvé</h3>
                                <p>Aucun utilisateur ne correspond à votre recherche.</p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>

</div>

@endsection
