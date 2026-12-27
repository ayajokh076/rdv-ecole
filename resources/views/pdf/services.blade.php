<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des services administratifs</title>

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
        <div class="subtitle">Liste des services administratifs</div>
    </div>

    <div class="date">
        Date de génération : {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom du service</th>
                <th>Description</th>
                <th>Localisation</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Statut</th>
            </tr>
        </thead>

        <tbody>
            @forelse($services as $index => $service)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->description ?? 'N/A' }}</td>
                    <td>{{ $service->location ?? 'N/A' }}</td>
                    <td>{{ $service->telephone ?? 'N/A' }}</td>
                    <td>{{ $service->email ?? 'N/A' }}</td>
                    <td>{{ $service->is_active ? 'Actif' : 'Inactif' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">
                        Aucun service administratif trouvé.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total des services : {{ $services->count() }}
    </div>

</body>
</html>
