<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des professeurs</title>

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
            font-weight: bold;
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
        <div class="subtitle">Liste des professeurs</div>
    </div>

    <div class="date">
        Date de génération : {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Matricule</th>
                <th>Spécialité</th>
                <th>Département</th>
                <th>Téléphone</th>
                <th>Bureau</th>
            </tr>
        </thead>

        <tbody>
            @forelse($professors as $index => $professor)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $professor->user?->name ?? 'N/A' }}</td>
                    <td>{{ $professor->user?->email ?? 'N/A' }}</td>
                    <td>{{ $professor->matricule }}</td>
                    <td>{{ $professor->specialite }}</td>
                    <td>{{ $professor->departement }}</td>
                    <td>{{ $professor->telephone ?? 'N/A' }}</td>
                    <td>{{ $professor->bureau ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">
                        Aucun professeur trouvé.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total des professeurs : {{ $professors->count() }}
    </div>

</body>
</html>
