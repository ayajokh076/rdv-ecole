<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Prendre rendez-vous | RDV École</title>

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

        .section-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .section-subtitle {
            color: #8A9992;
            font-size: 13px;
            line-height: 1.6;
        }

        .page-header {
            margin-bottom: 25px;
        }

        /* FORM CARD */

        .form-card {
            background: white;
            border: 1px solid #E8EEEA;
            border-radius: 15px;
            padding: 28px;
            max-width: 1050px;
        }

        .info-box {
            background: #E8F1EC;
            border: 1px solid #D5E7DC;
            padding: 16px 18px;
            border-radius: 11px;
            color: #477C69;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .form-section {
            margin-bottom: 27px;
        }

        .form-section-title {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 20px;
            padding-bottom: 13px;
            border-bottom: 1px solid #E8EEEA;
            color: #354B50;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #354B50;
        }

        .required {
            color: #B45B5B;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #E1E9E3;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            color: #354B50;
            background: white;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #477C69;
            box-shadow: 0 0 0 3px rgba(71,124,105,.10);
        }

        textarea {
            min-height: 115px;
            resize: vertical;
        }

        input::placeholder,
        textarea::placeholder {
            color: #A0ADA5;
        }

        .hint {
            color: #929F97;
            font-size: 11px;
            margin-top: 7px;
        }

        .error {
            color: #B45B5B;
            font-size: 12px;
            margin-top: 7px;
        }

        /* ALERTS */

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-error {
            background: #FFF0EE;
            color: #B74D43;
            border: 1px solid #F5D8D4;
        }

        /* BUTTONS */

        .buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
            padding-top: 22px;
            border-top: 1px solid #E8EEEA;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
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

        .btn-secondary {
            background: #E8F1EC;
            color: #477C69;
        }

        .btn-secondary:hover {
            background: #DCEBE1;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #9AA9A2;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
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

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full {
                grid-column: auto;
            }

            .buttons {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .buttons .btn {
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

            <a href="{{ route('student.appointments.create') }}" class="active">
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
                <h1 class="page-title">Prendre un rendez-vous</h1>

                <p class="page-subtitle">
                    Envoyez une nouvelle demande de rendez-vous.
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

            <h2 class="section-title">
                Nouvelle demande
            </h2>

            <p class="section-subtitle">
                Remplissez les informations ci-dessous pour demander un rendez-vous.
            </p>

        </div>

        @if($errors->any())

            <div class="alert alert-error">

                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

        @endif

        <div class="form-card">

            <div class="info-box">
                <strong>Information :</strong>
                Choisissez soit un professeur, soit un service administratif.
                Votre demande sera envoyée en attente de confirmation.
            </div>

            <form
                action="{{ route('student.appointments.store') }}"
                method="POST">

                @csrf

                <div class="form-section">

                    <h3 class="form-section-title">
                        01 — Destinataire
                    </h3>

                    <div class="form-grid">

                        <div class="form-group">

                            <label for="professor_id">
                                Professeur
                            </label>

                            <select name="professor_id" id="professor_id">

                                <option value="">
                                    Choisir un professeur
                                </option>

                                @foreach($professors as $professor)

                                    <option
                                        value="{{ $professor->id }}"
                                        {{ old('professor_id') == $professor->id ? 'selected' : '' }}>

                                        {{ $professor->user->name ?? 'Professeur' }}

                                        @if($professor->specialite)
                                            — {{ $professor->specialite }}
                                        @endif

                                    </option>

                                @endforeach

                            </select>

                            @error('professor_id')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="administrative_service_id">
                                Service administratif
                            </label>

                            <select
                                name="administrative_service_id"
                                id="administrative_service_id">

                                <option value="">
                                    Choisir un service
                                </option>

                                @foreach($services as $service)

                                    <option
                                        value="{{ $service->id }}"
                                        {{ old('administrative_service_id') == $service->id ? 'selected' : '' }}>

                                        {{ $service->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('administrative_service_id')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                </div>

                <div class="form-section">

                    <h3 class="form-section-title">
                        02 — Date et horaire
                    </h3>

                    <div class="form-grid">

                        <div class="form-group">

                            <label for="appointment_date">
                                Date du rendez-vous <span class="required">*</span>
                            </label>

                            <input
                                type="date"
                                name="appointment_date"
                                id="appointment_date"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('appointment_date') }}"
                                required>

                            @error('appointment_date')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="start_time">
                                Heure de début <span class="required">*</span>
                            </label>

                            <input
                                type="time"
                                name="start_time"
                                id="start_time"
                                value="{{ old('start_time') }}"
                                required>

                            @error('start_time')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="end_time">
                                Heure de fin <span class="required">*</span>
                            </label>

                            <input
                                type="time"
                                name="end_time"
                                id="end_time"
                                value="{{ old('end_time') }}"
                                required>

                            @error('end_time')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                </div>

                <div class="form-section">

                    <h3 class="form-section-title">
                        03 — Informations du rendez-vous
                    </h3>

                    <div class="form-grid">

                        <div class="form-group full">

                            <label for="subject">
                                Sujet du rendez-vous <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="subject"
                                id="subject"
                                placeholder="Exemple : Demande d'information"
                                value="{{ old('subject') }}"
                                maxlength="255"
                                required>

                            @error('subject')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="form-group full">

                            <label for="description">
                                Description
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                placeholder="Expliquez brièvement la raison de votre demande...">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                </div>

                <div class="buttons">

                    <a
                        href="{{ route('student.appointments.index') }}"
                        class="btn btn-secondary">

                        Annuler

                    </a>

                    <button type="submit" class="btn btn-primary">
                        Envoyer la demande
                    </button>

                </div>

            </form>

        </div>

        <footer class="footer">
            © {{ date('Y') }} RDV École — Tous droits réservés.
        </footer>

    </main>

</div>

<script>
    const professorSelect = document.getElementById('professor_id');
    const serviceSelect = document.getElementById('administrative_service_id');

    professorSelect.addEventListener('change', function () {
        if (this.value !== '') {
            serviceSelect.value = '';
        }
    });

    serviceSelect.addEventListener('change', function () {
        if (this.value !== '') {
            professorSelect.value = '';
        }
    });
</script>

</body>
</html>
