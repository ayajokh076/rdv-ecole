<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Professeur | RDV École</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F7F9F7;
            color: #354B50;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: white;
            border-right: 1px solid #E8EEEA;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 45px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #477C69;
            color: white;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
        }

        .menu-title {
            font-size: 11px;
            font-weight: 700;
            color: #9AA9A2;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 14px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #71817A;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #E8F1EC;
            color: #477C69;
        }

        .notification-badge {
            margin-left: auto;
            background: #B45B5B;
            color: white;
            min-width: 21px;
            height: 21px;
            padding: 0 6px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: #F8EEEE;
            color: #B45B5B;
            padding: 13px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .main {
            flex: 1;
            padding: 30px 40px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 42px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 800;
        }

        .page-subtitle {
            color: #8A9992;
            font-size: 13px;
            margin-top: 5px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 9px 15px;
            border-radius: 12px;
            border: 1px solid #E8EEEA;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #DDEAE5;
            color: #477C69;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 800;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
        }

        .user-role {
            font-size: 11px;
            color: #8A9992;
            margin-top: 3px;
        }

        .welcome {
            background: linear-gradient(120deg, #E1EEE8, #EDF3F7);
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 32px;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #71817A;
            font-size: 14px;
            line-height: 1.7;
        }

        .section-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            padding: 22px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .green {
            background: #E1EEE8;
        }

        .blue {
            background: #E5EEF7;
        }

        .orange {
            background: #F8EFE1;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #87958E;
            font-size: 13px;
        }

        .appointments-list {
            display: grid;
            gap: 15px;
        }

        .appointment-card {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            padding: 23px;
        }

        .appointment-card h3 {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .appointment-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .appointment-details p {
            font-size: 13px;
            color: #71817A;
            line-height: 1.6;
        }

        .appointment-details strong {
            color: #354B50;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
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

        .empty-state {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            text-align: center;
            padding: 40px 15px;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #94A19B;
            font-size: 13px;
        }

        .view-all-link {
            display: inline-block;
            text-decoration: none;
            color: #477C69;
            font-size: 13px;
            font-weight: 700;
            padding: 12px 17px;
            background: #E8F1EC;
            border-radius: 10px;
            margin-top: 18px;
            transition: 0.2s;
        }

        .view-all-link:hover {
            background: #DDEAE3;
        }

        .notifications-list {
            display: grid;
            gap: 12px;
            margin-bottom: 18px;
        }

        .notification-card {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 13px;
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .notification-card.unread {
            background: #F0F7F2;
            border-left: 4px solid #477C69;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 11px;
            background: #E1EEE8;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-content h3 {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .notification-content p {
            font-size: 13px;
            color: #71817A;
            line-height: 1.6;
        }

        .notification-date {
            display: block;
            font-size: 11px;
            color: #9AA9A2;
            margin-top: 8px;
        }

        .unread-label {
            display: inline-block;
            background: #E1EEE8;
            color: #477C69;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 8px;
        }

        .read-label {
            display: inline-block;
            background: #F0F1F0;
            color: #87958E;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 8px;
        }

        .all-notifications {
            display: inline-block;
            text-decoration: none;
            color: #477C69;
            font-size: 13px;
            font-weight: 700;
            padding: 12px 17px;
            background: #E8F1EC;
            border-radius: 10px;
            transition: 0.2s;
        }

        .all-notifications:hover {
            background: #DDEAE3;
        }

        .notification-empty {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            text-align: center;
            padding: 30px 15px;
            color: #87958E;
            font-size: 13px;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #9AA9A2;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 25px;
            }
        }

        @media (max-width: 650px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .main {
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
                margin-bottom: 25px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 22px;
            }

            .appointment-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">▦</div>
            <div class="brand-name">RDV École</div>
        </div>

        <div class="menu-title">Espace professeur</div>

        <nav class="menu">

            <a href="{{ route('dashboard.professeur') }}" class="active">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('professor.appointments.index') }}">
                <span>▣</span> Mes rendez-vous
            </a>

            <a href="{{ route('professor.availabilities.index') }}">
                <span>◷</span> Mes disponibilités
            </a>

            <a href="{{ route('notifications.index') }}">
                <span>♢</span> Notifications

                @if(($unreadNotifications ?? 0) > 0)
                    <span class="notification-badge">
                        {{ $unreadNotifications }}
                    </span>
                @endif
            </a>

        </nav>

        <div class="sidebar-bottom">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-button">
                    ↪ Déconnexion
                </button>
            </form>

        </div>

    </aside>

    <main class="main">

        <header class="topbar">

            <div>
                <h1 class="page-title">Mon espace professeur</h1>

                <p class="page-subtitle">
                    Gérez vos rendez-vous et vos disponibilités.
                </p>
            </div>

            <div class="user-info">

                <div class="avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <div class="user-name">
                        {{ $user->name }}
                    </div>

                    <div class="user-role">
                        Professeur
                    </div>
                </div>

            </div>

        </header>

        <section class="welcome">

            <h2>Bonjour, {{ $user->name }} 👋</h2>

            <p>
                Bienvenue dans votre espace professeur.
                Consultez vos demandes de rendez-vous,
                organisez votre emploi du temps et gérez
                vos disponibilités facilement.
            </p>

        </section>

        <h2 class="section-title">Vue d'ensemble</h2>

        <section class="stats">

            <div class="stat-card">

                <div class="stat-icon green">📅</div>

                <div class="stat-number">
                    {{ $totalAppointments }}
                </div>

                <div class="stat-label">
                    Rendez-vous enregistrés
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon blue">⏳</div>

                <div class="stat-number">
                    {{ $pendingAppointments }}
                </div>

                <div class="stat-label">
                    Demandes en attente
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon orange">👨‍🎓</div>

                <div class="stat-number">
                    {{ $totalStudents }}
                </div>

                <div class="stat-label">
                    Étudiants ayant des rendez-vous
                </div>

            </div>

        </section>

        <h2 class="section-title">Mes rendez-vous récents</h2>

        @if($recentAppointments->isEmpty())

            <section class="empty-state">

                <div class="empty-icon">📋</div>

                <h3>Aucun rendez-vous pour le moment</h3>

                <p>
                    Vos demandes de rendez-vous apparaîtront ici.
                </p>

                <a href="{{ route('professor.appointments.index') }}" class="view-all-link">
                    Consulter mes rendez-vous
                </a>

            </section>

        @else

            <section class="appointments-list">

                @foreach($recentAppointments as $appointment)

                    <div class="appointment-card">

                        <h3>{{ $appointment->subject }}</h3>

                        <div class="appointment-details">

                            <p>
                                <strong>Étudiant :</strong>

                                {{ $appointment->student?->user?->name ?? 'Non spécifié' }}
                            </p>

                            <p>
                                <strong>Date :</strong>

                                {{ $appointment->appointment_date->format('d/m/Y') }}
                            </p>

                            <p>
                                <strong>Heure :</strong>

                                {{ substr($appointment->start_time, 0, 5) }}
                                -
                                {{ substr($appointment->end_time, 0, 5) }}
                            </p>

                            <p>
                                <strong>Statut :</strong>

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

                            </p>

                        </div>

                    </div>

                @endforeach

            </section>

            <a href="{{ route('professor.appointments.index') }}" class="view-all-link">
                Voir tous mes rendez-vous →
            </a>

        @endif

        <!-- Notifications -->

        <h2 class="section-title" style="margin-top: 35px;">
            Mes notifications
        </h2>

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

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

</body>
</html>
