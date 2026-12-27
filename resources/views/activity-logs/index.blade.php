@extends('layouts.superadmin')

@section('title', 'Historique des activités')
@section('page-title', 'Historique des activités')
@section('page-subtitle', 'Suivi des actions effectuées sur la plateforme RDV École.')

@section('styles')
<style>
    .activity-intro {
        background: white;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 22px;
        border-left: 4px solid #5369df;
    }

    .activity-intro h2 {
        font-size: 17px;
        margin-bottom: 8px;
        color: #252b42;
    }

    .activity-intro p {
        color: #858da3;
        font-size: 13px;
        line-height: 1.7;
    }

    .filters-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(30, 45, 80, 0.04);
    }

    .filters-card h2 {
        font-size: 16px;
        margin-bottom: 18px;
        color: #252b42;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #303951;
    }

    .field input,
    .field select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #e1e4ed;
        border-radius: 8px;
        outline: none;
        background: white;
        font-size: 12px;
        color: #303951;
        transition: 0.2s;
    }

    .field input:focus,
    .field select:focus {
        border-color: #5369df;
        box-shadow: 0 0 0 3px rgba(83, 105, 223, 0.08);
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    .activity-btn {
        display: inline-block;
        border: none;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
        white-space: nowrap;
        transition: 0.2s;
    }

    .activity-btn-primary {
        background: #5369df;
        color: white;
    }

    .activity-btn-primary:hover {
        background: #4055c7;
    }

    .activity-btn-reset {
        background: #edf0f5;
        color: #59627a;
    }

    .activity-btn-reset:hover {
        background: #e1e5ed;
    }

    .history-card {
        background: white;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(30, 45, 80, 0.04);
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .history-header h2 {
        font-size: 17px;
        color: #252b42;
    }

    .activity-count {
        background: #edf0ff;
        color: #5369df;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .history-table th {
        background: #f7f8fc;
        color: #858da3;
        text-align: left;
        font-size: 11px;
        padding: 15px 12px;
        text-transform: uppercase;
        font-weight: 700;
    }

    .history-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #edf0f5;
        font-size: 12px;
        vertical-align: top;
        color: #626b80;
    }

    .history-table tbody tr:hover {
        background: #fafbff;
    }

    .user-name {
        font-weight: 700;
        color: #303951;
    }

    .user-email {
        display: block;
        color: #9299aa;
        font-size: 10px;
        margin-top: 4px;
    }

    .action-badge {
        display: inline-block;
        padding: 6px 10px;
        background: #edf0ff;
        color: #5369df;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .description {
        max-width: 300px;
        line-height: 1.6;
        color: #626b80;
        overflow-wrap: anywhere;
    }

    .activity-date {
        white-space: nowrap;
        color: #626b80;
        line-height: 1.8;
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px !important;
        color: #9299aa !important;
    }

    .pagination {
        margin-top: 22px;
    }

    .pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pagination a,
    .pagination span {
        font-size: 12px;
    }

    @media(max-width: 1100px) {
        .filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            width: 100%;
        }

        .filter-actions .activity-btn {
            flex: 1;
        }

        .history-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .filters-card,
        .history-card {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')

<section class="activity-intro">
    <h2>Journal des activités</h2>

    <p>
        Cette page permet de consulter les opérations effectuées
        par les utilisateurs, de rechercher une activité et de filtrer
        les résultats selon l'utilisateur, le type d'action et la date.
    </p>
</section>

<section class="filters-card">

    <h2>Rechercher et filtrer</h2>

    <form action="{{ route('activity-logs.index') }}" method="GET">

        <div class="filter-grid">

            <div class="field">
                <label for="search">Recherche</label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Utilisateur ou description..."
                >
            </div>

            <div class="field">
                <label for="action">Type d'action</label>

                <select name="action" id="action">
                    <option value="">Toutes les actions</option>

                    @foreach($actions as $action)
                        <option value="{{ $action }}"
                            {{ request('action') == $action ? 'selected' : '' }}>
                            {{ $action }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="user_id">Utilisateur</label>

                <select name="user_id" id="user_id">
                    <option value="">Tous les utilisateurs</option>

                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="date">Date</label>

                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ request('date') }}"
                >
            </div>

            <div class="filter-actions">
                <button type="submit" class="activity-btn activity-btn-primary">
                    Filtrer
                </button>

                <a href="{{ route('activity-logs.index') }}"
                   class="activity-btn activity-btn-reset">
                    Réinitialiser
                </a>
            </div>

        </div>

    </form>

</section>

<section class="history-card">

    <div class="history-header">

        <h2>Liste des activités</h2>

        <span class="activity-count">
            {{ $activities->total() }} activité(s)
        </span>

    </div>

    <div class="table-wrapper">

        <table class="history-table">

            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>Date et heure</th>
                </tr>
            </thead>

            <tbody>

                @forelse($activities as $activity)

                    <tr>

                        <td>
                            <span class="user-name">
                                {{ $activity->user?->name ?? 'Utilisateur supprimé' }}
                            </span>

                            @if($activity->user?->email)
                                <span class="user-email">
                                    {{ $activity->user->email }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="action-badge">
                                {{ $activity->action }}
                            </span>
                        </td>

                        <td>
                            <div class="description">
                                {{ $activity->description ?? 'Aucune description' }}
                            </div>
                        </td>

                        <td class="activity-date">
                            {{ $activity->created_at?->format('d/m/Y') }}
                            <br>
                            {{ $activity->created_at?->format('H:i') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="empty-state">
                            Aucune activité enregistrée pour le moment.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $activities->appends(request()->query())->links() }}
    </div>

</section>

@endsection
