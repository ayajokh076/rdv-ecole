<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Étudiant | RDV École</title>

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

        .menu-badge {
            margin-left: auto;
            background: #477C69;
            color: white;
            border-radius: 20px;
            padding: 3px 8px;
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

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 32px;
        }

        .info-card {
            display: block;
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            padding: 23px;
            color: #354B50;
            text-decoration: none;
            transition: .2s;
        }

        .info-card:hover {
            transform: translateY(-3px);
            border-color: #9ABBAA;
            box-shadow: 0 8px 20px rgba(30, 60, 45, .07);
        }

        .info-icon {
            font-size: 25px;
            margin-bottom: 15px;
        }

        .info-card h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .info-card p {
            font-size: 13px;
            color: #87958E;
            line-height: 1.6;
        }

        .card-link {
            display: inline-block;
            color: #477C69;
            font-size: 12px;
            font-weight: 700;
            margin-top: 13px;
        }

        .notification-section {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            padding: 23px;
            margin-bottom: 32px;
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .notification-header h2 {
            font-size: 18px;
        }

        .notification-count {
            background: #E1EEE8;
            color: #477C69;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .notification-item {
            padding: 16px;
            border: 1px solid #E8EEEA;
            border-radius: 11px;
            margin-bottom: 10px;
            background: #FCFDFC;
        }

        .notification-item.unread {
            border-left: 4px solid #477C69;
            background: #F6FAF7;
        }

        .notification-item h3 {
            font-size: 14px;
            margin-bottom: 7px;
        }

        .notification-item p {
            color: #71817A;
            font-size: 13px;
            line-height: 1.6;
        }

        .notification-item small {
            display: block;
            color: #9AA9A2;
            margin-top: 9px;
            font-size: 11px;
        }

        .notification-link {
            display: inline-block;
            color: #477C69;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            margin-top: 12px;
        }

        .notification-link:hover {
            text-decoration: underline;
        }

        .notification-empty {
            color: #87958E;
            font-size: 13px;
            padding: 15px 0;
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

        .empty-action {
            display: inline-block;
            margin-top: 16px;
            padding: 11px 17px;
            background: #E8F1EC;
            color: #477C69;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #9AA9A2;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .info-grid {
                grid-template-columns: 1fr;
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

            .menu a {
                margin-bottom: 4px;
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

        <div class="menu-title">Espace étudiant</div>

        <nav class="menu">

            <a href="{{ route('dashboard.etudiant') }}" class="active">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('student.appointments.index') }}">
                <span>▣</span> Mes rendez-vous
            </a>

            <a href="{{ route('student.appointments.create') }}">
                <span>＋</span> Prendre un rendez-vous
            </a>

            <a href="{{ route('student.professors.index') }}">
                <span>♧</span> Professeurs
            </a>

            <a href="{{ route('student.services.index') }}">
                <span>▤</span> Services administratifs
            </a>

            <a href="{{ route('notifications.index') }}">
                <span>♢</span> Notifications

                @if(($unreadNotifications ?? 0) > 0)
                    <span class="menu-badge">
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
                <h1 class="page-title">Mon espace étudiant</h1>

                <p class="page-subtitle">
                    Gérez facilement vos rendez-vous scolaires.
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
                        Étudiant
                    </div>
                </div>

            </div>

        </header>

        <section class="welcome">

            <h2>Bonjour, {{ $user->name }} 👋</h2>

            <p>
                Bienvenue dans votre espace personnel.
                Consultez les disponibilités des professeurs,
                demandez un rendez-vous et suivez vos demandes
                depuis un seul endroit.
            </p>

        </section>

        <h2 class="section-title">Mes services</h2>

        <section class="info-grid">

            <a href="{{ route('student.appointments.create') }}" class="info-card">
                <div class="info-icon">📅</div>

                <h3>Prendre un rendez-vous</h3>

                <p>
                    Demandez un rendez-vous avec un professeur
                    ou un service administratif.
                </p>

                <span class="card-link">Prendre un rendez-vous →</span>
            </a>

            <a href="{{ route('student.professors.index') }}" class="info-card">
                <div class="info-icon">🕒</div>

                <h3>Consulter les professeurs</h3>

                <p>
                    Découvrez les professeurs et consultez
                    leurs informations et disponibilités.
                </p>

                <span class="card-link">Voir les professeurs →</span>
            </a>

            <a href="{{ route('student.services.index') }}" class="info-card">
                <div class="info-icon">🔔</div>

                <h3>Services administratifs</h3>

                <p>
                    Consultez les services administratifs
                    et leurs informations de contact.
                </p>

                <span class="card-link">Voir les services →</span>
            </a>

        </section>

        <section class="notification-section">

            <div class="notification-header">

                <h2>🔔 Notifications récentes</h2>

                <span class="notification-count">
                    {{ $unreadNotifications ?? 0 }} non lue(s)
                </span>

            </div>

            @forelse($recentNotifications as $notification)

                <div class="notification-item {{ $notification->read_at ? '' : 'unread' }}">

                    <h3>{{ $notification->title }}</h3>

                    <p>{{ $notification->message }}</p>

                    <small>
                        {{ $notification->created_at->format('d/m/Y à H:i') }}
                    </small>

                </div>

            @empty

                <p class="notification-empty">
                    Vous n'avez reçu aucune notification pour le moment.
                </p>

            @endforelse

            <a href="{{ route('notifications.index') }}" class="notification-link">
                Voir toutes les notifications →
            </a>

        </section>

        <h2 class="section-title">Mes rendez-vous récents</h2>

        @if($recentAppointments->isEmpty())

            <section class="empty-state">

                <div class="empty-icon">📋</div>

                <h3>Aucun rendez-vous pour le moment</h3>

                <p>
                    Vos demandes de rendez-vous apparaîtront ici.
                </p>

                <a href="{{ route('student.appointments.create') }}" class="empty-action">
                    Prendre un rendez-vous
                </a>

            </section>

        @else

            <section class="appointments-list">

                @foreach($recentAppointments as $appointment)

                    <div class="appointment-card">

                        <h3>{{ $appointment->subject }}</h3>

                        <div class="appointment-details">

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
                                <strong>Destinataire :</strong>

                                @if($appointment->professor)
                                    {{ $appointment->professor->user?->name ?? 'Professeur' }}
                                @elseif($appointment->administrativeService)
                                    {{ $appointment->administrativeService->name }}
                                @else
                                    Non spécifié
                                @endif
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

            <a href="{{ route('student.appointments.index') }}" class="notification-link">
                Voir tous mes rendez-vous →
            </a>

        @endif

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

</body>
</html>
