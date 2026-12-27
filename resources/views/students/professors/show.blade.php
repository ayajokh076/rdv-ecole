<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Détails du professeur | RDV École</title>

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

        /* BUTTONS */

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 19px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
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

        .back-link {
            display: inline-block;
            color: #477C69;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* PROFILE */

        .profile-card {
            background: linear-gradient(110deg, #E1EEE8, #EDF3F7);
            border: 1px solid #DCEAE2;
            border-radius: 15px;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 22px;
            margin-bottom: 25px;
        }

        .profile-avatar {
            width: 85px;
            height: 85px;
            flex-shrink: 0;
            border-radius: 20px;
            background: white;
            color: #477C69;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 800;
        }

        .profile-info h1 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .speciality {
            color: #477C69;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .profile-description {
            color: #71817A;
            font-size: 13px;
            line-height: 1.6;
        }

        /* SECTION CARDS */

        .section-card {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .section-card h2 {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .info-item {
            background: #F7F9F7;
            border: 1px solid #EEF2EF;
            border-radius: 11px;
            padding: 17px;
            min-width: 0;
        }

        .info-item p {
            color: #8A9992;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .info-item strong {
            font-size: 13px;
            color: #354B50;
            overflow-wrap: anywhere;
        }

        /* AVAILABILITIES */

        .availability-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .availability-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #F7F9F7;
            border: 1px solid #E8EEEA;
            border-radius: 11px;
        }

        .day-name {
            font-size: 13px;
            font-weight: 700;
        }

        .time {
            color: #477C69;
            background: #E8F1EC;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: #8A9992;
            font-size: 13px;
            background: #F7F9F7;
            border-radius: 11px;
            border: 1px dashed #DCE5DE;
            line-height: 1.7;
        }

        .empty-icon {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #E8EEEA;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #9AA9A2;
            font-size: 12px;
        }

        /* RESPONSIVE */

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

            .profile-card {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px;
            }

            .profile-info h1 {
                font-size: 21px;
            }

            .info-grid,
            .availability-list {
                grid-template-columns: 1fr;
            }

            .availability-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .actions {
                flex-direction: column-reverse;
            }

            .actions a {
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

            <a href="{{ route('student.professors.index') }}" class="active">
                <span>♧</span> Professeurs
            </a>

            <a href="{{ route('student.services.index') }}">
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
                <h1 class="page-title">Détails du professeur</h1>

                <p class="page-subtitle">
                    Consultez le profil et les disponibilités du professeur.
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

        <a href="{{ route('student.professors.index') }}" class="back-link">
            ← Retour à la liste des professeurs
        </a>

        <div class="profile-card">

            <div class="profile-avatar">
                {{ strtoupper(substr($professor->user->name ?? 'P', 0, 1)) }}
            </div>

            <div class="profile-info">

                <h1>
                    {{ $professor->user->name ?? 'Professeur' }}
                </h1>

                <div class="speciality">
                    {{ $professor->specialite ?: 'Spécialité non renseignée' }}
                </div>

                <p class="profile-description">
                    Consultez les informations et les disponibilités de ce professeur.
                </p>

            </div>

        </div>

        <div class="section-card">

            <h2>Informations du professeur</h2>

            <div class="info-grid">

                <div class="info-item">
                    <p>Nom complet</p>
                    <strong>
                        {{ $professor->user->name ?? 'Non renseigné' }}
                    </strong>
                </div>

                <div class="info-item">
                    <p>Matricule</p>
                    <strong>
                        {{ $professor->matricule ?: 'Non renseigné' }}
                    </strong>
                </div>

                <div class="info-item">
                    <p>Spécialité</p>
                    <strong>
                        {{ $professor->specialite ?: 'Non renseignée' }}
                    </strong>
                </div>

                <div class="info-item">
                    <p>Département</p>
                    <strong>
                        {{ $professor->departement ?: 'Non renseigné' }}
                    </strong>
                </div>

                <div class="info-item">
                    <p>Téléphone</p>
                    <strong>
                        {{ $professor->telephone ?: 'Non renseigné' }}
                    </strong>
                </div>

                <div class="info-item">
                    <p>Bureau</p>
                    <strong>
                        {{ $professor->bureau ?: 'Non renseigné' }}
                    </strong>
                </div>

            </div>

        </div>

        <div class="section-card">

            <h2>Disponibilités hebdomadaires</h2>

            @if($professor->availabilities->count() > 0)

                <div class="availability-list">

                    @foreach($professor->availabilities as $availability)

                        <div class="availability-item">

                            <div class="day-name">
                                {{ $days[$availability->day_of_week] ?? 'Jour inconnu' }}
                            </div>

                            <div class="time">
                                {{ substr($availability->start_time, 0, 5) }}
                                -
                                {{ substr($availability->end_time, 0, 5) }}
                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty">

                    <div class="empty-icon">📅</div>

                    Aucune disponibilité n'est actuellement enregistrée pour ce professeur.

                </div>

            @endif

            <div class="actions">

                <a
                    href="{{ route('student.professors.index') }}"
                    class="btn btn-light">
                    Retour
                </a>

                <a
                    href="{{ route('student.appointments.create', ['professor_id' => $professor->id]) }}"
                    class="btn btn-primary">
                    Prendre rendez-vous
                </a>

            </div>

        </div>

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

</body>
</html>
