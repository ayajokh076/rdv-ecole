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
            background: #f5f7f5;
            color: #344b43;
            padding: 35px;
        }

        .container {
            max-width: 1300px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #82918a;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-primary {
            background: #477c69;
            color: white;
        }

        .btn-accept {
            background: #e5f4eb;
            color: #327653;
        }

        .btn-refuse {
            background: #fcebea;
            color: #b94b4b;
        }

        .btn-reset {
            background: #e7f0eb;
            color: #477c69;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #e5f4eb;
            color: #327653;
        }

        .error {
            background: #fdeaea;
            color: #b94b4b;
        }

        .filters {
            background: white;
            padding: 18px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .filters form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filters input,
        .filters select {
            flex: 1;
            min-width: 180px;
            padding: 12px;
            border: 1px solid #e2e9e4;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            background: white;
            color: #344b43;
        }

        .table-card {
            background: white;
            border-radius: 16px;
            padding: 22px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        th {
            text-align: left;
            padding: 15px 12px;
            color: #87958e;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 1px solid #edf0ed;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f2f0;
            font-size: 12px;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .subject {
            font-weight: 700;
            color: #344b43;
        }

        .muted {
            color: #84928b;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pending {
            background: #fff3d9;
            color: #a87822;
        }

        .accepted {
            background: #e5f4eb;
            color: #327653;
        }

        .refused {
            background: #fcebea;
            color: #b94b4b;
        }

        .cancelled {
            background: #eeeeee;
            color: #777777;
        }

        .completed {
            background: #e6efff;
            color: #4569a8;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 150px;
        }

        .actions form {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .actions textarea {
            width: 100%;
            min-height: 55px;
            padding: 8px;
            border: 1px solid #e2e9e4;
            border-radius: 7px;
            resize: vertical;
            font-family: inherit;
            font-size: 11px;
        }

        .note {
            margin-top: 6px;
            color: #84928b;
            font-size: 11px;
            max-width: 180px;
            overflow-wrap: anywhere;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #91a098;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 600px) {
            body {
                padding: 18px;
            }

            h1 {
                font-size: 23px;
            }

            .filters form {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Mes rendez-vous</h1>

            <p class="subtitle">
                Consultez les demandes et gérez vos rendez-vous.
            </p>
        </div>

        <a href="{{ route('dashboard.professeur') }}" class="btn btn-primary">
            ← Retour au tableau de bord
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="filters">

        <form action="{{ route('professor.appointments.index') }}" method="GET">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Rechercher par sujet ou étudiant..."
            >

            <select name="status">

                <option value="">Tous les statuts</option>

                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>
                    En attente
                </option>

                <option value="Accepted" {{ request('status') === 'Accepted' ? 'selected' : '' }}>
                    Accepté
                </option>

                <option value="Refused" {{ request('status') === 'Refused' ? 'selected' : '' }}>
                    Refusé
                </option>

                <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>
                    Annulé
                </option>

                <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>
                    Terminé
                </option>

            </select>

            <input
                type="date"
                name="date"
                value="{{ request('date') }}"
            >

            <button type="submit" class="btn btn-primary">
                Filtrer
            </button>

            <a href="{{ route('professor.appointments.index') }}" class="btn btn-reset">
                Réinitialiser
            </a>

        </form>

    </div>

    <div class="table-card">

        <table>

            <thead>
                <tr>
                    <th>Sujet</th>
                    <th>Étudiant</th>
                    <th>Date</th>
                    <th>Horaire</th>
                    <th>Salle</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($appointments as $appointment)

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

                    <tr>

                        <td class="subject">

                            {{ $appointment->subject }}

                            @if($appointment->description)
                                <div class="note">
                                    {{ $appointment->description }}
                                </div>
                            @endif

                        </td>

                        <td>
                            {{ $appointment->student?->user?->name ?? '—' }}
                        </td>

                        <td>
                            {{ $appointment->appointment_date?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td>
                            {{ substr($appointment->start_time, 0, 5) }}
                            -
                            {{ substr($appointment->end_time, 0, 5) }}
                        </td>

                        <td>
                            {{ $appointment->room?->name ?? '—' }}
                        </td>

                        <td>

                            <span class="status {{ $statusClasses[$appointment->status] ?? 'pending' }}">
                                {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                            </span>

                            @if($appointment->professor_note)
                                <div class="note">
                                    Note : {{ $appointment->professor_note }}
                                </div>
                            @endif

                        </td>

                        <td>

                            <div class="actions">

                                @if($appointment->status === 'Pending')

                                    <form
                                        action="{{ route('professor.appointments.update', $appointment) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <textarea
                                            name="professor_note"
                                            placeholder="Note facultative..."
                                        >{{ old('professor_note') }}</textarea>

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="Accepted"
                                        >

                                        <button type="submit" class="btn btn-accept">
                                            ✓ Accepter
                                        </button>

                                    </form>

                                    <form
                                        action="{{ route('professor.appointments.update', $appointment) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment refuser ce rendez-vous ?');"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="professor_note"
                                            value="{{ $appointment->professor_note }}"
                                        >

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="Refused"
                                        >

                                        <button type="submit" class="btn btn-refuse">
                                            ✕ Refuser
                                        </button>

                                    </form>

                                @else

                                    <span class="muted">
                                        Demande déjà traitée
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            Aucun rendez-vous trouvé.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="pagination">
            {{ $appointments->links() }}
        </div>

    </div>

</div>

</body>
</html>
