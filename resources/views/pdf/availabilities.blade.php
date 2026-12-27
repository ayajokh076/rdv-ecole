<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des disponibilités</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 12px;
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
            padding: 7px;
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
        <div class="subtitle">Liste des disponibilités des professeurs</div>
    </div>

    <div class="date">
        Date de génération : {{ now()->format('d/m/Y H:i') }}
    </div>

    @php
        $days = [
            0 => 'Dimanche',
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
            6 => 'Samedi',
        ];
    @endphp

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Professeur</th>
                <th>Jour</th>
                <th>Heure de début</th>
                <th>Heure de fin</th>
                <th>Statut</th>
            </tr>
        </thead>

        <tbody>
            @forelse($availabilities as $index => $availability)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $availability->professor?->user?->name ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $days[$availability->day_of_week] ?? 'N/A' }}
                    </td>

                    <td>{{ $availability->start_time }}</td>
                    <td>{{ $availability->end_time }}</td>

                    <td>
                        {{ $availability->is_active ? 'Active' : 'Inactive' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">
                        Aucune disponibilité trouvée.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total des disponibilités : {{ $availabilities->count() }}
    </div>

</body>
</html>
