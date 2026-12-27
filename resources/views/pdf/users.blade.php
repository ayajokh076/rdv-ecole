<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs - RDV École</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #263445;
            margin: 25px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #3456a1;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #3456a1;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .header p {
            color: #718096;
            margin: 5px 0;
        }

        h2 {
            color: #3456a1;
            font-size: 15px;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #3456a1;
            color: white;
            padding: 11px 8px;
            text-align: left;
        }

        td {
            border: 1px solid #dce4f0;
            padding: 10px 8px;
        }

        tr:nth-child(even) {
            background-color: #f5f7fb;
        }

        .role {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 5px;
            background-color: #e8edff;
            color: #3456a1;
            font-weight: bold;
        }

        .total {
            margin-top: 18px;
            text-align: right;
            font-weight: bold;
            color: #3456a1;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #718096;
        }

        .footer {
            margin-top: 35px;
            padding-top: 12px;
            border-top: 1px solid #dce4f0;
            text-align: center;
            color: #8793a5;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>RDV ÉCOLE</h1>
        <p>Gestion des rendez-vous scolaires</p>
        <p>Liste des utilisateurs administratifs</p>
        <p>Document généré le : {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <h2>Liste des utilisateurs</h2>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Date de création</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->email }}</td>

                    <td>
                        <span class="role">
                            {{ $user->role?->name ?? 'Non défini' }}
                        </span>
                    </td>

                    <td>{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Aucun utilisateur trouvé.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Nombre total d'utilisateurs : {{ $users->count() }}
    </div>

    <div class="footer">
        RDV École - Document généré automatiquement
    </div>

</body>
</html>
