@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Vue générale de votre établissement.')

@section('styles')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, #477C69, #6C9B83);
        color: white;
        padding: 28px 32px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .welcome-banner h2 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .welcome-banner p {
        font-size: 14px;
        opacity: .9;
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid #E9EFEB;
        border-radius: 15px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .icon-green {
        background: #E8F3EC;
        color: #477C69;
    }

    .icon-blue {
        background: #EAF1FA;
        color: #5682B5;
    }

    .icon-orange {
        background: #FFF2E4;
        color: #D89545;
    }

    .icon-red {
        background: #FCEBEC;
        color: #D56B70;
    }

    .stat-number {
        font-size: 25px;
        font-weight: 800;
        color: #354B50;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 12px;
        color: #8A9992;
        margin-top: 5px;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 20px;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #E9EFEB;
        border-radius: 15px;
        overflow: hidden;
    }

    .card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #EEF2EF;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .card-header h3 {
        font-size: 15px;
        font-weight: 800;
        color: #354B50;
        margin: 0;
    }

    .card-body {
        padding: 20px 22px;
    }

    .table-container {
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 520px;
    }

    .dashboard-table th {
        padding: 12px 15px;
        background: #F8FAF8;
        color: #87958E;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .dashboard-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #F0F3F0;
        color: #52645C;
        font-size: 12px;
    }

    .dashboard-table tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #FFF3DF;
        color: #C58A35;
    }

    .status-accepted {
        background: #E7F4EB;
        color: #47845B;
    }

    .status-refused {
        background: #FCEBEC;
        color: #C85F65;
    }

    .status-cancelled {
        background: #EEF0F1;
        color: #75818A;
    }

    .status-default {
        background: #EEF3EF;
        color: #64766B;
    }

    .empty-state {
        text-align: center;
        padding: 30px 15px;
        color: #9AA69F;
        font-size: 13px;
    }

    .notification-item {
        display: flex;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #F0F3F0;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-icon {
        width: 37px;
        height: 37px;
        border-radius: 11px;
        background: #E8F3EC;
        color: #477C69;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-title {
        font-size: 12px;
        font-weight: 700;
        color: #354B50;
        margin-bottom: 4px;
    }

    .notification-message {
        font-size: 11px;
        color: #87958E;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .notification-date {
        font-size: 10px;
        color: #A0AAA4;
        margin-top: 6px;
    }

    .notification-unread {
        background: #F8FBF8;
        border-radius: 9px;
        padding-left: 9px;
        padding-right: 9px;
    }

    .all-notifications {
        display: inline-block;
        color: #477C69;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .all-notifications:hover {
        text-decoration: underline;
    }

    @media (max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .welcome-banner {
            padding: 22px;
        }

        .welcome-banner h2 {
            font-size: 19px;
        }

        .card-header,
        .card-body {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')

<div class="welcome-banner">
    <h2>Bienvenue, {{ $user->name ?? auth()->user()->name }} 👋</h2>
    <p>Voici un aperçu de l'activité de votre établissement.</p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon icon-green">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div>
            <div class="stat-number">{{ $totalStudents ?? 0 }}</div>
            <div class="stat-label">Total des étudiants</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-blue">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div>
            <div class="stat-number">{{ $totalProfessors ?? 0 }}</div>
            <div class="stat-label">Total des professeurs</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-orange">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div>
            <div class="stat-number">{{ $totalAppointments ?? 0 }}</div>
            <div class="stat-label">Total des rendez-vous</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-red">
            <i class="fas fa-clock"></i>
        </div>
        <div>
            <div class="stat-number">{{ $pendingAppointments ?? 0 }}</div>
            <div class="stat-label">Rendez-vous en attente</div>
        </div>
    </div>

</div>

<div class="content-grid">

    {{-- Rendez-vous récents --}}
    <div class="dashboard-card">
        <div class="card-header">
            <h3><i class="fas fa-calendar-alt"></i> Rendez-vous récents</h3>
            <a href="{{ route('appointments.index') }}" class="all-notifications">
                Voir tout
            </a>
        </div>

        <div class="table-container">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Sujet</th>
                        <th>Date</th>
                        <th>Statut</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentAppointments ?? [] as $appointment)
                        @php
                            $status = strtolower($appointment->status ?? '');

                            $statusClass = match($status) {
                                'pending' => 'status-pending',
                                'accepted' => 'status-accepted',
                                'refused' => 'status-refused',
                                'cancelled', 'canceled' => 'status-cancelled',
                                default => 'status-default',
                            };

                            $statusLabel = match($status) {
                                'pending' => 'En attente',
                                'accepted' => 'Accepté',
                                'refused' => 'Refusé',
                                'cancelled', 'canceled' => 'Annulé',
                                default => $appointment->status ?? '-',
                            };
                        @endphp

                        <tr>
                            <td>{{ $appointment->student->user->name ?? '-' }}</td>
                            <td>{{ $appointment->subject ?? '-' }}</td>
                            <td>
                                {{ $appointment->appointment_date
                                    ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y')
                                    : '-' }}
                            </td>
                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="fas fa-calendar-times"></i>
                                    <p>Aucun rendez-vous récent.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Notifications récentes --}}
    <div class="dashboard-card">
        <div class="card-header">
            <h3><i class="fas fa-bell"></i> Notifications récentes</h3>
            <a href="{{ route('notifications.index') }}" class="all-notifications">
                Voir tout
            </a>
        </div>

        <div class="card-body">

            @forelse($recentNotifications ?? [] as $notification)
                <div class="notification-item {{ empty($notification->read_at) ? 'notification-unread' : '' }}">

                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                    </div>

                    <div class="notification-content">
                        <div class="notification-title">
                            {{ $notification->title ?? 'Notification' }}
                        </div>

                        <div class="notification-message">
                            {{ $notification->message ?? $notification->body ?? '' }}
                        </div>

                        <div class="notification-date">
                            {{ $notification->created_at?->format('d/m/Y H:i') ?? '' }}
                        </div>
                    </div>

                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-bell-slash"></i>
                    <p>Aucune notification récente.</p>
                </div>
            @endforelse

            <div style="text-align:center; margin-top:15px;">
                <a href="{{ route('notifications.index') }}" class="all-notifications">
                    Toutes les notifications →
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
