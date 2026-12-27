<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Administration') | RDV École</title>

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
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            min-height: 100vh;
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
            color: #354B50;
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

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #71817A;
            padding: 13px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #E8F1EC;
            color: #477C69;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .notification-badge {
            margin-left: auto;
            background: #B45B5B;
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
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
            padding: 13px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #F3E2E2;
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
            margin-bottom: 30px;
            gap: 15px;
        }

        .page-title {
            font-size: 25px;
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

        /* CONTENT */

        .page-content {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #9AA9A2;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .main {
                padding: 25px;
            }
        }

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .menu a {
                padding: 11px 9px;
                font-size: 11px;
                gap: 7px;
            }

            .sidebar-bottom {
                margin-top: 15px;
                padding-top: 10px;
            }

            .main {
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    {{-- STYLES DES PAGES --}}
    @yield('styles')

</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">▦</div>
            <div class="brand-name">RDV École</div>
        </div>

        <div class="menu-title">Administration</div>

        <nav class="menu">

            <a href="{{ route('dashboard.admin') }}"
               class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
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

    {{-- MAIN CONTENT --}}

    <main class="main">

        <header class="topbar">

            <div>
                <h1 class="page-title">
                    @yield('page-title', 'Administration')
                </h1>

                <p class="page-subtitle">
                    @yield('page-subtitle', 'Espace d’administration RDV École.')
                </p>
            </div>

            <div class="user-info">

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div>
                    <div class="user-name">
                        {{ auth()->user()->name ?? 'Administrateur' }}
                    </div>

                    <div class="user-role">
                        Administrateur
                    </div>
                </div>

            </div>

        </header>

        <div class="page-content">

            @yield('content')

        </div>

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

{{-- SCRIPTS DES PAGES --}}
@yield('scripts')

</body>
</html>
