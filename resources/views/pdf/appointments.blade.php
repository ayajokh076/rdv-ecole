<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des rendez-vous</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #666;
            font-size: 11px;
        }

        .date {
            text-align: right;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #e9e9e9;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>RDV ÉCOLE</h1>
        <div class="subtitle">Liste des rendez-vous</div>
    </div>

    <div class="date">
        Date de génération : {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Étudiant</th>
                <th>Professeur / Service</th>
                <th>Date</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Salle</th>
                <th>Sujet</th>
                <th>Statut</th>
            </tr>
        </thead>

        <tbody>
            @forelse($appointments as $index => $appointment)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $appointment->student?->user?->name ?? 'N/A' }}
                    </td>

                    <td>
                        @if($appointment->professor)
                            {{ $appointment->professor->user?->name ?? 'N/A' }}
                        @elseif($appointment->administrativeService)
                            {{ $appointment->administrativeService->name }}
                        @else
                            N/A
                        @endif
                    </td>

                    <td>
                        {{ $appointment->appointment_date?->format('d/m/Y') ?? 'N/A' }}
                    </td>

                    <td>{{ $appointment->start_time }}</td>
                    <td>{{ $appointment->end_time }}</td>

                    <td>
                        {{ $appointment->room?->name ?? 'N/A' }}
                    </td>

                    <td>{{ $appointment->subject }}</td>

                    <td>{{ $appointment->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">
                        Aucun rendez-vous trouvé.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total des rendez-vous : {{ $appointments->count() }}
    </div>

</body>
</html>
