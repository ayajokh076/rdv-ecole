<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifications | RDV École</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F5F7F6;
            color: #354B50;
        }

        .topbar {
            background: white;
            padding: 18px 5%;
            border-bottom: 1px solid #E8EEEA;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            color: #477C69;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .topbar a {
            text-decoration: none;
            color: #477C69;
            font-size: 13px;
            font-weight: 700;
        }

        .topbar .logout {
            background: #FCE8E7;
            color: #B94C47;
            padding: 9px 13px;
            border-radius: 8px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 22px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #89968F;
            font-size: 13px;
        }

        .notification-alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .notification-success {
            background: #E1EEE8;
            color: #35634F;
        }

        .notification-error {
            background: #FCE8E7;
            color: #A33F3A;
        }

        .notification-error p + p {
            margin-top: 5px;
        }

        .notification-summary {
            background: white;
            border: 1px solid #E8EEEA;
            padding: 22px 25px;
            border-radius: 13px;
            margin-bottom: 23px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .summary-label {
            color: #718078;
            font-size: 13px;
            font-weight: 700;
        }

        .summary-number {
            font-size: 29px;
            font-weight: 800;
            color: #354B50;
            margin-top: 5px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #E8F1EC;
            color: #477C69;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .notification-btn {
            border: none;
            padding: 10px 15px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-green {
            background: #477C69;
            color: white;
        }

        .btn-green:hover {
            background: #365F50;
        }

        .btn-red {
            background: #FCE8E7;
            color: #B94C47;
        }

        .btn-red:hover {
            background: #F7D8D6;
        }

        .notification-actions-top {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 18px;
        }

        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .notification-item {
            background: white;
            padding: 21px;
            border-radius: 13px;
            border: 1px solid #E8EEEA;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .notification-item.unread {
            border-left: 4px solid #477C69;
            background: #FCFEFC;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-content h3 {
            font-size: 14px;
            margin-bottom: 8px;
            font-weight: 800;
            color: #354B50;
        }

        .notification-content p {
            color: #71817A;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .notification-content small {
            display: block;
            margin-top: 10px;
            color: #9AA9A2;
            font-size: 11px;
        }

        .notification-status {
            display: inline-block;
            margin-top: 11px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .unread-status {
            background: #E8F1EC;
            color: #477C69;
        }

        .read-status {
            background: #F0F3F0;
            color: #7D8984;
        }

        .notification-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .notification-actions form {
            margin: 0;
        }

        .notification-empty {
            background: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 13px;
            border: 1px solid #E8EEEA;
        }

        .notification-empty .empty-icon {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .notification-empty h3 {
            font-size: 16px;
            margin-bottom: 8px;
            color: #354B50;
        }

        .notification-empty p {
            color: #89968F;
            font-size: 12px;
        }

        .notification-pagination {
            margin-top: 22px;
        }

        @media(max-width: 700px) {
            .container {
                margin: 22px auto;
                padding: 0 15px;
            }

            .notification-item {
                flex-direction: column;
            }

            .notification-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .notification-actions form {
                flex: 1;
            }

            .notification-actions .notification-btn {
                width: 100%;
            }

            .notification-actions-top form,
            .notification-actions-top button {
                width: 100%;
            }

            .notification-summary {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

@php
    $role = auth()->user()->role?->name;

    $dashboardRoute = match ($role) {
        'Etudiant' => 'dashboard.etudiant',
        'Professeur' => 'dashboard.professeur',
        'Admin' => 'dashboard.admin',
        'Super Admin' => 'dashboard.superadmin',
        default => null,
    };
@endphp

<header class="topbar">

    <div class="brand">
        RDV École
    </div>

    <div class="topbar-actions">

        @if($dashboardRoute)
            <a href="{{ route($dashboardRoute) }}">
                ← Retour au tableau de bord
            </a>
        @endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="notification-btn logout">
                Déconnexion
            </button>
        </form>

    </div>

</header>

<main class="container">

    <div class="page-heading">
        <h1>Notifications</h1>
        <p>Consultez et gérez les notifications de votre compte.</p>
    </div>

    @if(session('success'))
        <div class="notification-alert notification-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="notification-alert notification-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="notification-alert notification-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="notification-summary">

        <div>
            <div class="summary-label">
                Notifications non lues
            </div>

            <div class="summary-number">
                {{ $unreadCount }}
            </div>
        </div>

        <div class="summary-icon">
            ♢
        </div>

    </div>

    @if($notifications->count() > 0)

        @if($unreadCount > 0)

            <div class="notification-actions-top">

                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="notification-btn btn-green">
                        ✓ Tout marquer comme lu
                    </button>
                </form>

            </div>

        @endif

        <div class="notification-list">

            @foreach($notifications as $notification)

                <div class="notification-item {{ $notification->read_at ? '' : 'unread' }}">

                    <div class="notification-content">

                        <h3>{{ $notification->title }}</h3>

                        <p>{{ $notification->message }}</p>

                        @if($notification->appointment)
                            <small>
                                Rendez-vous :
                                {{ $notification->appointment->appointment_date?->format('d/m/Y') }}
                            </small>
                        @endif

                        <small>
                            {{ $notification->created_at->format('d/m/Y à H:i') }}
                        </small>

                        @if($notification->read_at)
                            <span class="notification-status read-status">
                                Lue
                            </span>
                        @else
                            <span class="notification-status unread-status">
                                Non lue
                            </span>
                        @endif

                    </div>

                    <div class="notification-actions">

                        @if(!$notification->read_at)

                            <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="notification-btn btn-green">
                                    Marquer comme lue
                                </button>
                            </form>

                        @endif

                        <form
                            action="{{ route('notifications.destroy', $notification) }}"
                            method="POST"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette notification ?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="notification-btn btn-red">
                                Supprimer
                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="notification-pagination">
            {{ $notifications->links() }}
        </div>

    @else

        <div class="notification-empty">

            <div class="empty-icon">🔔</div>

            <h3>Aucune notification</h3>

            <p>
                Vous n'avez pas encore reçu de notification.
            </p>

        </div>

    @endif

</main>

</body>
</html>
