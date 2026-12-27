<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes rendez-vous | RDV École</title>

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

        /* SIDEBAR */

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

        /* MAIN */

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
            gap: 15px;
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

        /* PAGE HEADER */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .section-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .section-subtitle {
            color: #8A9992;
            font-size: 13px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            background: #477C69;
            color: white;
            padding: 12px 19px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #35664D;
            transform: translateY(-2px);
        }

        /* ALERTS */

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #E8F5EC;
            color: #31744B;
            border: 1px solid #D2EAD9;
        }

        .alert-error {
            background: #FFF0EE;
            color: #B74D43;
            border: 1px solid #F5D8D4;
        }

        /* STATISTICS */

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
            padding: 23px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(30, 60, 45, .06);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            background: #E8F1EC;
            color: #477C69;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .stat-card p {
            color: #87958E;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-card h2 {
            color: #354B50;
            font-size: 27px;
            font-weight: 800;
        }

        /* TABLE */

        .table-container {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 32px;
        }

        .table-header {
            padding: 23px;
            border-bottom: 1px solid #E8EEEA;
        }

        .table-header h2 {
            font-size: 18px;
            font-weight: 800;
        }

        .table-header p {
            color: #87958E;
            font-size: 13px;
            margin-top: 6px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            background: #F7F9F7;
            color: #87958E;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: left;
            padding: 16px;
            letter-spacing: .4px;
        }

        td {
            padding: 17px 16px;
            border-top: 1px solid #EFF2EF;
            font-size: 13px;
            color: #71817A;
        }

        tbody tr:hover {
            background: #FCFDFC;
        }

        td strong {
            color: #354B50;
            font-weight: 700;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .pending {
            background: #FFF2D8;
            color: #A87920;
        }

        .accepted {
            background: #E1F2E7;
            color: #398052;
        }

        .refused,
        .cancelled {
            background: #F8E6E6;
            color: #B45B5B;
        }

        .completed {
            background: #E8EDF5;
            color: #536B91;
        }

        /* ACTION */

        .btn-cancel {
            background: #F8EEEE;
            color: #B45B5B;
            border: 1px solid #F0DADA;
            border-radius: 9px;
            padding: 8px 13px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            font-family: inherit;
            transition: .2s;
        }

        .btn-cancel:hover {
            background: #F2DDDD;
        }

        .no-action {
            color: #B3BDB6;
        }

        /* EMPTY */

        .empty {
            text-align: center;
            padding: 45px 20px;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: #E8F1EC;
            font-size: 29px;
        }

        .empty h3 {
            font-size: 17px;
            margin-bottom: 9px;
            color: #354B50;
        }

        .empty p {
            color: #87958E;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .pagination {
            padding: 20px;
            border-top: 1px solid #E8EEEA;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination svg {
            width: 18px;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #9AA9A2;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .stats {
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

            .main {
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 25px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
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

            <a href="{{ route('dashboard.etudiant') }}">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('student.appointments.index') }}" class="active">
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
                <h1 class="page-title">Mes rendez-vous</h1>

                <p class="page-subtitle">
                    Consultez et gérez vos demandes de rendez-vous.
                </p>
            </div>

            <div class="user-info">

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="user-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="user-role">
                        Étudiant
                    </div>
                </div>

            </div>

        </header>

        <div class="page-header">

            <div>
                <h2 class="section-title">Historique de mes rendez-vous</h2>

                <p class="section-subtitle">
                    Retrouvez toutes vos demandes au même endroit.
                </p>
            </div>

            <a href="{{ route('student.appointments.create') }}"
               class="btn-primary">
                ＋ Nouveau rendez-vous
            </a>

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Total des rendez-vous</p>
                        <h2>{{ $appointments->total() }}</h2>
                    </div>

                    <div class="stat-icon">▣</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Demandes en attente</p>
                        <h2>{{ $appointments->getCollection()->where('status', 'Pending')->count() }}</h2>
                    </div>

                    <div class="stat-icon">◷</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Demandes acceptées</p>
                        <h2>{{ $appointments->getCollection()->where('status', 'Accepted')->count() }}</h2>
                    </div>

                    <div class="stat-icon">✓</div>
                </div>
            </div>

        </div>

        <div class="table-container">

            <div class="table-header">

                <h2>Liste de mes demandes</h2>

                <p>
                    Consultez le destinataire, la date et le statut de chaque demande.
                </p>

            </div>

            @if($appointments->count() > 0)

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Sujet</th>
                                <th>Destinataire</th>
                                <th>Date</th>
                                <th>Horaire</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($appointments as $appointment)

                                <tr>

                                    <td>
                                        <strong>{{ $appointment->subject }}</strong>
                                    </td>

                                    <td>
                                        @if($appointment->professor)
                                            {{ $appointment->professor->user->name ?? 'Professeur' }}
                                        @elseif($appointment->administrativeService)
                                            {{ $appointment->administrativeService->name }}
                                        @else
                                            Non défini
                                        @endif
                                    </td>

                                    <td>
                                        {{ $appointment->appointment_date->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        {{ substr($appointment->start_time, 0, 5) }}
                                        -
                                        {{ substr($appointment->end_time, 0, 5) }}
                                    </td>

                                    <td>

                                        @php
                                            $statusClasses = [
                                                'Pending' => 'pending',
                                                'Accepted' => 'accepted',
                                                'Refused' => 'refused',
                                                'Cancelled' => 'cancelled',
                                                'Completed' => 'completed',
                                            ];

                                            $statusLabels = [
                                                'Pending' => 'En attente',
                                                'Accepted' => 'Accepté',
                                                'Refused' => 'Refusé',
                                                'Cancelled' => 'Annulé',
                                                'Completed' => 'Terminé',
                                            ];
                                        @endphp

                                        <span class="status {{ $statusClasses[$appointment->status] ?? 'cancelled' }}">
                                            {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                                        </span>

                                    </td>

                                    <td>

                                        @if($appointment->status === 'Pending')

                                            <form
                                                action="{{ route('student.appointments.cancel', $appointment) }}"
                                                method="POST"
                                                onsubmit="return confirm('Voulez-vous vraiment annuler ce rendez-vous ?');">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn-cancel">
                                                    Annuler
                                                </button>

                                            </form>

                                        @else

                                            <span class="no-action">—</span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="pagination">
                    {{ $appointments->links() }}
                </div>

            @else

                <div class="empty">

                    <div class="empty-icon">📅</div>

                    <h3>Aucun rendez-vous</h3>

                    <p>
                        Vous n'avez pas encore effectué de demande de rendez-vous.
                    </p>

                    <a href="{{ route('student.appointments.create') }}"
                       class="btn-primary">
                        ＋ Prendre un rendez-vous
                    </a>

                </div>

            @endif

        </div>

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

</body>
</html>
