<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Super Admin') | RDV École</title>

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

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 255px;
            min-width: 255px;
            flex-shrink: 0;
            background: #FFFFFF;
            border-right: 1px solid #E8EEEA;
            padding: 26px 17px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #477C69;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            color: #354B50;
        }

        .menu-title {
            font-size: 10px;
            font-weight: 800;
            color: #A0ADA6;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            padding: 0 12px;
            margin: 12px 0 13px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #71817A;
            padding: 11px 13px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #E8F1EC;
            color: #477C69;
        }

        .menu a.active {
            font-weight: 800;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .notification-badge {
            margin-left: auto;
            background: #B45B5B;
            color: white;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: #F8EEEE;
            color: #B45B5B;
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #F3DFDF;
        }

        /* MAIN */

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 23px;
            font-weight: 800;
            color: #354B50;
        }

        .page-subtitle {
            color: #8A9992;
            font-size: 13px;
            margin-top: 5px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 8px 14px;
            border-radius: 11px;
            border: 1px solid #E8EEEA;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #EEE8F5;
            color: #80669B;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 800;
            font-size: 15px;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
        }

        .user-role {
            font-size: 11px;
            color: #80669B;
            margin-top: 3px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid #E8EEEA;
            text-align: center;
            color: #9AA9A2;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 1150px) {
            .sidebar {
                width: 230px;
                min-width: 230px;
            }

            .main {
                padding: 25px;
            }
        }

        @media (max-width: 750px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                padding: 17px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-title {
                margin-top: 8px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .menu a {
                font-size: 11px;
                padding: 10px;
            }

            .sidebar-bottom {
                padding-top: 15px;
            }

            .main {
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 22px;
            }
        }

        @yield('styles')
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">▦</div>

            <div class="brand-name">
                RDV École
            </div>
        </div>

        <div class="menu-title">
            Super Administration
        </div>

        <nav class="menu">

            <a href="{{ route('dashboard.superadmin') }}"
               class="{{ request()->routeIs('dashboard.superadmin') ? 'active' : '' }}">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('users.index') }}"
               class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
                Utilisateurs
            </a>

            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>
                Étudiants
            </a>

            <a href="{{ route('professors.index') }}"
               class="{{ request()->routeIs('professors.*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>
                Professeurs
            </a>

            <a href="{{ route('appointments.index') }}"
               class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span>
                Rendez-vous
            </a>

            <a href="{{ route('rooms.index') }}"
               class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span>
                Salles
            </a>

            <a href="{{ route('administrative-services.index') }}"
               class="{{ request()->routeIs('administrative-services.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Services administratifs
            </a>

            <a href="{{ route('availabilities.index') }}"
               class="{{ request()->routeIs('availabilities.*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span>
                Disponibilités
            </a>

            <a href="{{ route('calendar.index') }}"
               class="{{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Calendrier
            </a>

            <a href="{{ route('statistics.index') }}"
               class="{{ request()->routeIs('statistics.*') ? 'active' : '' }}">
                <span class="menu-icon">▥</span>
                Statistiques
            </a>

            <a href="{{ route('activity-logs.index') }}"
               class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Historique des actions
            </a>

            <a href="{{ route('pdf.users') }}">
                <span class="menu-icon">▧</span>
                Export PDF utilisateurs
            </a>

            <a href="{{ route('notifications.index') }}"
               class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <span class="menu-icon">♢</span>
                Notifications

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

    <!-- MAIN CONTENT -->

    <main class="main">

        <header class="topbar">

            <div>
                <h1 class="page-title">
                    @yield('page-title', 'Super Administration')
                </h1>

                <p class="page-subtitle">
                    @yield('page-subtitle', 'Gestion globale de la plateforme.')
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
                        Super Administrateur
                    </div>
                </div>

            </div>

        </header>

        @yield('content')

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

</body>
</html>
