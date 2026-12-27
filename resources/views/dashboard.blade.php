<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | RDV École</title>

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

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #FFFFFF;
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
            align-items: center;
            justify-content: center;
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
            font-weight: 500;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #E8F1EC;
            color: #477C69;
        }

        .menu-icon {
            font-size: 18px;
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

        .logout-button:hover {
            background: #F3E1E1;
        }

        /* Main */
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

        /* Welcome */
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

        /* Statistics */
        .section-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 35px;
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

        .purple {
            background: #EEE8F5;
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

        /* Appointments */
        .appointments {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            padding: 25px;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
        }

        .empty-icon {
            font-size: 42px;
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

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #9AA9A2;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 1000px) {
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

            .menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 5px;
            }

            .menu-title {
                margin-bottom: 10px;
            }

            .sidebar-bottom {
                margin-top: 15px;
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
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">▦</div>
            <div class="brand-name">RDV École</div>
        </div>

        <div class="menu-title">Menu principal</div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="active">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a href="#">
                <span class="menu-icon">▣</span>
                Rendez-vous
            </a>

            <a href="#">
                <span class="menu-icon">◷</span>
                Disponibilités
            </a>

            <a href="#">
                <span class="menu-icon">♙</span>
                Professeurs
            </a>

            <a href="#">
                <span class="menu-icon">▤</span>
                Services
            </a>

            <a href="#">
                <span class="menu-icon">♧</span>
                Notifications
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

    <!-- Main Content -->
    <main class="main">

        <header class="topbar">

            <div>
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">
                    Bienvenue sur votre espace de gestion.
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
                        {{ auth()->user()->role?->name ?? 'Utilisateur' }}
                    </div>
                </div>
            </div>

        </header>

        <!-- Welcome -->
        <section class="welcome">
            <h2>Bonjour, {{ auth()->user()->name }} 👋</h2>

            <p>
                Bienvenue dans votre espace RDV École.
                Retrouvez ici les informations et les statistiques
                de gestion des rendez-vous scolaires.
            </p>
        </section>

        <!-- Statistics -->
        <h2 class="section-title">Vue d'ensemble</h2>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon green">♙</div>

                <div class="stat-number">
                    {{ $totalStudents }}
                </div>

                <div class="stat-label">
                    Total étudiants
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">♧</div>

                <div class="stat-number">
                    {{ $totalProfessors }}
                </div>

                <div class="stat-label">
                    Total professeurs
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">▣</div>

                <div class="stat-number">
                    {{ $totalAppointments }}
                </div>

                <div class="stat-label">
                    Total rendez-vous
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">◷</div>

                <div class="stat-number">
                    {{ $pendingAppointments }}
                </div>

                <div class="stat-label">
                    Rendez-vous en attente
                </div>
            </div>

        </section>

        <!-- Recent Appointments -->
        <section class="appointments">

            <h2 class="section-title">
                Rendez-vous récents
            </h2>

            <div class="empty-state">
                <div class="empty-icon">📅</div>

                <h3>Aucun rendez-vous pour le moment</h3>

                <p>
                    Les rendez-vous enregistrés apparaîtront
                    ici prochainement.
                </p>
            </div>

        </section>

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

</body>
</html>
