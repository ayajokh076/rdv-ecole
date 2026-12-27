<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Services administratifs | RDV École</title>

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
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #E8F1EC;
            color: #477C69;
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
            min-width: 0;
            padding: 30px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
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
            margin-bottom: 25px;
        }

        .page-header h2 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #8A9992;
            font-size: 13px;
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 18px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: #477C69;
            color: white;
        }

        .btn-primary:hover {
            background: #35664D;
            transform: translateY(-1px);
        }

        .btn-light {
            background: #E8F1EC;
            color: #477C69;
        }

        .btn-light:hover {
            background: #DCEBE1;
        }

        /* SEARCH */

        .search-box {
            background: white;
            padding: 18px;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .search-form {
            display: flex;
            gap: 12px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 12px 14px;
            border: 1px solid #E1E9E3;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            color: #354B50;
        }

        .search-form input:focus {
            border-color: #477C69;
        }

        .results-info {
            color: #8A9992;
            font-size: 13px;
            margin-bottom: 17px;
        }

        .results-info strong {
            color: #477C69;
        }

        /* SERVICES */

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .service-card {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            padding: 23px;
            transition: .2s;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(50, 80, 60, .06);
        }

        .service-icon {
            width: 48px;
            height: 48px;
            background: #E8F1EC;
            color: #477C69;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .service-card h3 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 11px;
            overflow-wrap: anywhere;
        }

        .description {
            color: #8A9992;
            font-size: 12px;
            line-height: 1.7;
            min-height: 60px;
            margin-bottom: 18px;
        }

        .service-details {
            border-top: 1px solid #E8EEEA;
            padding-top: 15px;
            margin-bottom: 18px;
            flex: 1;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 13px;
            font-size: 12px;
        }

        .detail-label {
            color: #8A9992;
            flex-shrink: 0;
        }

        .detail-value {
            color: #354B50;
            font-weight: 700;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            background: #E8F1EC;
            color: #477C69;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        /* EMPTY */

        .empty {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            text-align: center;
            padding: 55px 20px;
            grid-column: 1 / -1;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .empty h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .empty p {
            color: #8A9992;
            font-size: 13px;
        }

        .pagination {
            margin-top: 25px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #9AA9A2;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .services-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 850px) {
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

            .services-grid {
                grid-template-columns: 1fr;
            }

            .search-form {
                flex-direction: column;
            }

            .search-form .btn {
                width: 100%;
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

            <a href="{{ route('student.appointments.index') }}">
                <span>▣</span> Mes rendez-vous
            </a>

            <a href="{{ route('student.appointments.create') }}">
                <span>＋</span> Prendre un rendez-vous
            </a>

            <a href="{{ route('student.professors.index') }}">
                <span>♧</span> Professeurs
            </a>

            <a href="{{ route('student.services.index') }}" class="active">
                <span>▤</span> Services administratifs
            </a>

            <a href="{{ route('notifications.index') }}">
                <span>♢</span> Notifications
            </a>

        </nav>

        <div class="sidebar-bottom">

            <form action="{{ route('logout') }}" method="POST">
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
                <h1 class="page-title">Espace Étudiant</h1>

                <p class="page-subtitle">
                    Consultez les services de votre établissement.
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

        <section>

            <div class="page-header">

                <div>
                    <h2>Services administratifs</h2>

                    <p>
                        Consultez les services disponibles dans votre établissement.
                    </p>
                </div>

                <a href="{{ route('student.appointments.create') }}"
                   class="btn btn-primary">
                    + Prendre rendez-vous
                </a>

            </div>

            <div class="search-box">

                <form
                    action="{{ route('student.services.index') }}"
                    method="GET"
                    class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Rechercher un service..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        Rechercher
                    </button>

                    @if(request('search'))
                        <a href="{{ route('student.services.index') }}"
                           class="btn btn-light">
                            Réinitialiser
                        </a>
                    @endif

                </form>

            </div>

            <div class="results-info">
                <strong>{{ $services->total() }}</strong>
                service(s) disponible(s)
            </div>

            <div class="services-grid">

                @forelse($services as $service)

                    <div class="service-card">

                        <div class="service-icon">
                            🏢
                        </div>

                        <h3>{{ $service->name }}</h3>

                        <p class="description">
                            {{ $service->description ?: 'Aucune description disponible pour ce service.' }}
                        </p>

                        <div class="service-details">

                            <div class="detail-row">
                                <span class="detail-label">Localisation</span>

                                <span class="detail-value">
                                    {{ $service->location ?: 'Non renseignée' }}
                                </span>
                            </div>

                            <div class="detail-row">
                                <span class="detail-label">Téléphone</span>

                                <span class="detail-value">
                                    {{ $service->telephone ?: 'Non renseigné' }}
                                </span>
                            </div>

                            <div class="detail-row">
                                <span class="detail-label">Email</span>

                                <span class="detail-value">
                                    {{ $service->email ?: 'Non renseigné' }}
                                </span>
                            </div>

                            <div class="detail-row">
                                <span class="detail-label">Disponibilité</span>

                                <span class="status">
                                    Actif
                                </span>
                            </div>

                        </div>

                        <a
                            href="{{ route('student.appointments.create', ['administrative_service_id' => $service->id]) }}"
                            class="btn btn-primary">

                            Prendre rendez-vous

                        </a>

                    </div>

                @empty

                    <div class="empty">

                        <div class="empty-icon">🏢</div>

                        <h3>Aucun service disponible</h3>

                        <p>
                            Aucun service administratif ne correspond à votre recherche.
                        </p>

                    </div>

                @endforelse

            </div>

            <div class="pagination">
                {{ $services->links() }}
            </div>

        </section>

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

</body>
</html>
