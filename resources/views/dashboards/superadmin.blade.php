@extends('layouts.superadmin')

@section('title', 'Dashboard Super Admin')

@section('page-title', 'Dashboard Super Admin')

@section('page-subtitle', 'Supervision et gestion globale de la plateforme.')

@section('styles')

/* WELCOME */

.welcome {
    background: linear-gradient(120deg, #E1EEE8, #EDF2EE);
    border: 1px solid #E1EBE5;
    border-radius: 15px;
    padding: 27px 30px;
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.welcome h2 {
    font-size: 21px;
    font-weight: 800;
    margin-bottom: 9px;
}

.welcome p {
    color: #71817A;
    font-size: 13px;
    line-height: 1.7;
    max-width: 650px;
}

.super-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 13px;
    border-radius: 20px;
    background: #FFFFFF;
    color: #477C69;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* SECTIONS */

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 17px;
}

.section-title {
    font-size: 16px;
    font-weight: 800;
    color: #354B50;
}

.section-description {
    font-size: 12px;
    color: #94A19B;
    margin-top: 5px;
}

/* STATISTICS */

.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border: 1px solid #E8EEEA;
    border-radius: 13px;
    padding: 20px;
    transition: .2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(30, 60, 45, .05);
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 17px;
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.green { background: #E1EEE8; color: #477C69; }
.blue { background: #E5EEF7; color: #587B9E; }
.purple { background: #EEE8F5; color: #80669B; }
.orange { background: #F8EFE1; color: #B38A45; }

.stat-number {
    font-size: 27px;
    font-weight: 800;
    color: #354B50;
    margin-bottom: 5px;
}

.stat-label {
    color: #87958E;
    font-size: 12px;
    font-weight: 500;
}

/* MANAGEMENT */

.management-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 30px;
}

.management-card {
    display: block;
    background: white;
    border: 1px solid #E8EEEA;
    border-radius: 13px;
    padding: 19px;
    transition: .2s;
}

.management-card:hover {
    transform: translateY(-3px);
    border-color: #A5C1B2;
    box-shadow: 0 7px 18px rgba(30, 60, 45, .06);
}

.management-card:focus-visible {
    outline: 3px solid #477C69;
    outline-offset: 3px;
}

.management-card .icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    background: #E8F1EC;
    color: #477C69;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 20px;
    margin-bottom: 13px;
}

.management-card h3 {
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 7px;
    color: #354B50;
}

.management-card p {
    color: #87958E;
    font-size: 12px;
    line-height: 1.6;
}

/* TABLE */

.content-card {
    background: white;
    border: 1px solid #E8EEEA;
    border-radius: 13px;
    overflow: hidden;
    margin-bottom: 30px;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.appointments-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

.appointments-table th,
.appointments-table td {
    padding: 15px 18px;
    text-align: left;
    border-bottom: 1px solid #EDF1EE;
    font-size: 12px;
}

.appointments-table th {
    color: #87958E;
    font-weight: 700;
    background: #FAFCFA;
    white-space: nowrap;
}

.appointments-table td {
    color: #596D64;
}

.appointments-table tbody tr:hover {
    background: #FAFCFA;
}

.appointments-table tr:last-child td {
    border-bottom: none;
}

.appointment-subject {
    font-weight: 700;
    color: #354B50 !important;
}

/* STATUS */

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-pending {
    background: #FFF2D8;
    color: #A87920;
}

.status-accepted {
    background: #E1F2E7;
    color: #398052;
}

.status-refused,
.status-cancelled {
    background: #F8E6E6;
    color: #B45B5B;
}

.status-completed {
    background: #E8EDF5;
    color: #536B91;
}

/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 38px 15px;
    background: white;
    border: 1px solid #E8EEEA;
    border-radius: 13px;
    margin-bottom: 30px;
}

.empty-icon {
    font-size: 34px;
    margin-bottom: 12px;
}

.empty-state h3 {
    font-size: 14px;
    margin-bottom: 7px;
}

.empty-state p {
    color: #94A19B;
    font-size: 12px;
}

/* ACTIVITIES */

.activities-list {
    display: grid;
    gap: 10px;
    margin-bottom: 30px;
}

.activity-card {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    background: white;
    border: 1px solid #E8EEEA;
    border-radius: 12px;
    padding: 16px 18px;
}

.activity-icon {
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #EEE8F5;
    color: #765A91;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 18px;
}

.activity-content {
    flex: 1;
    min-width: 0;
}

.activity-content h3 {
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 5px;
}

.activity-content p {
    font-size: 12px;
    color: #71817A;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.activity-user {
    font-size: 11px;
    color: #477C69;
    font-weight: 700;
    margin-top: 7px;
}

.activity-date {
    display: block;
    font-size: 10px;
    color: #9AA9A2;
    margin-top: 5px;
}

.activity-empty,
.notification-empty {
    background: white;
    border: 1px solid #E8EEEA;
    border-radius: 13px;
    text-align: center;
    padding: 27px 15px;
    color: #87958E;
    font-size: 12px;
    margin-bottom: 20px;
}

/* NOTIFICATIONS */

.notifications-list {
    display: grid;
    gap: 10px;
    margin-bottom: 16px;
}

.notification-card {
    background: white;
    border: 1px solid #E8EEEA;
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
}

.notification-card.unread {
    background: #F4F8F5;
    border-left: 3px solid #477C69;
}

.notification-icon {
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #E1EEE8;
    color: #477C69;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 18px;
}

.notification-content {
    flex: 1;
    min-width: 0;
}

.notification-content h3 {
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 5px;
}

.notification-content p {
    font-size: 12px;
    color: #71817A;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.notification-date {
    display: block;
    font-size: 10px;
    color: #9AA9A2;
    margin-top: 7px;
}

.unread-label,
.read-label {
    display: inline-block;
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    margin-top: 7px;
}

.unread-label {
    background: #E1EEE8;
    color: #477C69;
}

.read-label {
    background: #F0F1F0;
    color: #87958E;
}

.all-notifications {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #477C69;
    font-size: 12px;
    font-weight: 800;
    padding: 11px 15px;
    background: #E8F1EC;
    border-radius: 9px;
    transition: .2s;
    margin-bottom: 20px;
}

.all-notifications:hover {
    background: #DDEAE3;
}

/* RESPONSIVE */

@media (max-width: 1150px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .management-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 750px) {
    .welcome {
        align-items: flex-start;
        flex-direction: column;
        padding: 22px;
    }
}

@media (max-width: 480px) {
    .stats,
    .management-grid {
        grid-template-columns: 1fr;
    }

    .welcome h2 {
        font-size: 18px;
    }

    .stat-card {
        padding: 17px;
    }
}

@endsection


@section('content')

<!-- WELCOME -->

<section class="welcome">

    <div>
        <h2>Bienvenue, {{ $user->name }} 👋</h2>

        <p>
            Vous disposez d'un accès global à la plateforme
            RDV École. Gérez les utilisateurs, contrôlez les
            activités et consultez les statistiques générales.
        </p>
    </div>

    <span class="super-label">
        ✦ ACCÈS COMPLET
    </span>

</section>


<!-- STATISTIQUES -->

<div class="section-heading">
    <div>
        <h2 class="section-title">Statistiques générales</h2>
        <p class="section-description">
            Vue globale des données de la plateforme.
        </p>
    </div>
</div>

<section class="stats">

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon green">♙</div>
        </div>

        <div class="stat-number">
            {{ $totalStudents }}
        </div>

        <div class="stat-label">
            Total étudiants
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon blue">♧</div>
        </div>

        <div class="stat-number">
            {{ $totalProfessors }}
        </div>

        <div class="stat-label">
            Total professeurs
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon purple">▣</div>
        </div>

        <div class="stat-number">
            {{ $totalAppointments }}
        </div>

        <div class="stat-label">
            Total rendez-vous
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon orange">◷</div>
        </div>

        <div class="stat-number">
            {{ $pendingAppointments }}
        </div>

        <div class="stat-label">
            Rendez-vous en attente
        </div>
    </div>

</section>


<!-- ADMINISTRATION -->

<div class="section-heading">
    <div>
        <h2 class="section-title">
            Administration de la plateforme
        </h2>

        <p class="section-description">
            Accès rapide aux principales fonctionnalités.
        </p>
    </div>
</div>

<section class="management-grid">

    <a href="{{ route('users.index') }}" class="management-card">
        <div class="icon">👥</div>

        <h3>Gestion des utilisateurs</h3>

        <p>
            Consulter et administrer les comptes
            des utilisateurs de la plateforme.
        </p>
    </a>

    <a href="{{ route('appointments.index') }}" class="management-card">
        <div class="icon">📅</div>

        <h3>Gestion des rendez-vous</h3>

        <p>
            Superviser toutes les demandes
            et les rendez-vous enregistrés.
        </p>
    </a>

    <a href="{{ route('calendar.index') }}" class="management-card">
        <div class="icon">🗓️</div>

        <h3>Calendrier</h3>

        <p>
            Consulter les rendez-vous selon
            les jours, semaines et mois.
        </p>
    </a>

    <a href="{{ route('statistics.index') }}" class="management-card">
        <div class="icon">📊</div>

        <h3>Statistiques</h3>

        <p>
            Consulter les indicateurs et les
            statistiques globales du système.
        </p>
    </a>

    <a href="{{ route('activity-logs.index') }}" class="management-card">
        <div class="icon">📋</div>

        <h3>Historique des actions</h3>

        <p>
            Suivre les opérations réalisées
            par les utilisateurs.
        </p>
    </a>

    <a href="{{ route('pdf.statistics') }}" class="management-card">
        <div class="icon">📄</div>

        <h3>Export PDF des statistiques</h3>

        <p>
            Générer et télécharger le rapport
            des statistiques de la plateforme.
        </p>
    </a>

</section>


<!-- RENDEZ-VOUS -->

<div class="section-heading">
    <div>
        <h2 class="section-title">
            Derniers rendez-vous enregistrés
        </h2>

        <p class="section-description">
            Les cinq rendez-vous les plus récents.
        </p>
    </div>
</div>

@if($recentAppointments->isEmpty())

    <section class="empty-state">

        <div class="empty-icon">📋</div>

        <h3>Aucun rendez-vous enregistré</h3>

        <p>
            Les rendez-vous apparaîtront ici dès leur création.
        </p>

    </section>

@else

    <div class="content-card">

        <div class="table-wrapper">

            <table class="appointments-table">

                <thead>
                    <tr>
                        <th>Sujet</th>
                        <th>Étudiant</th>
                        <th>Destinataire</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Statut</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($recentAppointments as $appointment)

                        <tr>

                            <td class="appointment-subject">
                                {{ $appointment->subject }}
                            </td>

                            <td>
                                {{ $appointment->student?->user?->name ?? 'Non spécifié' }}
                            </td>

                            <td>
                                @if($appointment->professor)
                                    {{ $appointment->professor->user?->name ?? 'Professeur' }}
                                @elseif($appointment->administrativeService)
                                    {{ $appointment->administrativeService->name }}
                                @else
                                    Non spécifié
                                @endif
                            </td>

                            <td>
                                {{ $appointment->appointment_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>
                                {{ $appointment->start_time ? substr($appointment->start_time, 0, 5) : '-' }}
                            </td>

                            <td>

                                @switch($appointment->status)

                                    @case('Pending')
                                        <span class="status status-pending">
                                            En attente
                                        </span>
                                        @break

                                    @case('Accepted')
                                        <span class="status status-accepted">
                                            Accepté
                                        </span>
                                        @break

                                    @case('Refused')
                                        <span class="status status-refused">
                                            Refusé
                                        </span>
                                        @break

                                    @case('Cancelled')
                                        <span class="status status-cancelled">
                                            Annulé
                                        </span>
                                        @break

                                    @case('Completed')
                                        <span class="status status-completed">
                                            Terminé
                                        </span>
                                        @break

                                    @default
                                        {{ $appointment->status }}

                                @endswitch

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endif


<!-- ACTIVITÉS -->

<div class="section-heading">
    <div>
        <h2 class="section-title">Dernières activités</h2>

        <p class="section-description">
            Les cinq dernières opérations réalisées sur la plateforme.
        </p>
    </div>
</div>

@if(isset($recentActivities) && $recentActivities->isNotEmpty())

    <section class="activities-list">

        @foreach($recentActivities as $activity)

            <div class="activity-card">

                <div class="activity-icon">
                    📋
                </div>

                <div class="activity-content">

                    <h3>
                        {{ $activity->action }}
                    </h3>

                    <p>
                        {{ $activity->description }}
                    </p>

                    <div class="activity-user">
                        Par :
                        {{ $activity->user?->name ?? 'Utilisateur supprimé' }}
                    </div>

                    <span class="activity-date">
                        {{ $activity->created_at->format('d/m/Y à H:i') }}
                    </span>

                </div>

            </div>

        @endforeach

    </section>

@else

    <div class="activity-empty">
        📋 Aucune activité enregistrée pour le moment.
    </div>

@endif


<!-- NOTIFICATIONS -->

<div class="section-heading">
    <div>
        <h2 class="section-title">Mes notifications</h2>

        <p class="section-description">
            Les cinq dernières notifications reçues.
        </p>
    </div>
</div>

@if(isset($recentNotifications) && $recentNotifications->isNotEmpty())

    <section class="notifications-list">

        @foreach($recentNotifications as $notification)

            <div class="notification-card {{ is_null($notification->read_at) ? 'unread' : '' }}">

                <div class="notification-icon">
                    ♢
                </div>

                <div class="notification-content">

                    <h3>
                        {{ $notification->title }}
                    </h3>

                    <p>
                        {{ $notification->message }}
                    </p>

                    <span class="notification-date">
                        {{ $notification->created_at->format('d/m/Y à H:i') }}
                    </span>

                    @if(is_null($notification->read_at))

                        <span class="unread-label">
                            Non lue
                        </span>

                    @else

                        <span class="read-label">
                            Lue
                        </span>

                    @endif

                </div>

            </div>

        @endforeach

    </section>

@else

    <div class="notification-empty">
        ♢ Aucune notification pour le moment.
    </div>

@endif

<a href="{{ route('notifications.index') }}" class="all-notifications">
    Voir toutes les notifications →
</a>

@endsection
