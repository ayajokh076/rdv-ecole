
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <title>Statistiques RDV École</title>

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
            margin-bottom: 20px;
        }

        .header h1 {
            color: #3456a1;
            font-size: 23px;
            margin: 0 0 8px;
        }

        .header p {
            color: #718096;
            margin: 4px 0;
        }

        h2 {
            color: #3456a1;
            font-size: 15px;
            margin-top: 22px;
            margin-bottom: 10px;
        }

        .cards {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px;
        }

        .card {
            background-color: #f1f5fb;
            border: 1px solid #dce4f0;
            padding: 12px;
            text-align: center;
            width: 25%;
        }

        .card-label {
            color: #64748b;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .card-value {
            color: #3456a1;
            font-size: 20px;
            font-weight: bold;
        }

        table.statistics {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.statistics th {
            background-color: #3456a1;
            color: white;
            padding: 9px;
            text-align: left;
        }

        table.statistics td {
            border: 1px solid #dce4f0;
            padding: 8px;
        }

        table.statistics tr:nth-child(even) {
            background-color: #f7f9fc;
        }

        .percentage {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .percentage td {
            border: 1px solid #dce4f0;
            padding: 10px;
            width: 50%;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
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
        <p>Rapport des statistiques des rendez-vous</p>
        <p>Année : {{ $year }}</p>
        <p>Document généré le : {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <h2>1. Statistiques générales</h2>

    <table class="cards">
        <tr>
            <td class="card">
                <div class="card-label">Total étudiants</div>
                <div class="card-value">{{ $totalStudents }}</div>
            </td>

            <td class="card">
                <div class="card-label">Total professeurs</div>
                <div class="card-value">{{ $totalProfessors }}</div>
            </td>

            <td class="card">
                <div class="card-label">Total rendez-vous</div>
                <div class="card-value">{{ $totalAppointments }}</div>
            </td>
        </tr>
    </table>

    <h2>2. Répartition des rendez-vous par statut</h2>

    <table class="statistics">
        <thead>
            <tr>
                <th>Statut</th>
                <th>Nombre de rendez-vous</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>En attente</td>
                <td>{{ $pendingAppointments }}</td>
            </tr>

            <tr>
                <td>Acceptés</td>
                <td>{{ $acceptedAppointments }}</td>
            </tr>

            <tr>
                <td>Refusés</td>
                <td>{{ $refusedAppointments }}</td>
            </tr>

            <tr>
                <td>Annulés</td>
                <td>{{ $cancelledAppointments }}</td>
            </tr>

            <tr>
                <td>Terminés</td>
                <td>{{ $completedAppointments }}</td>
            </tr>
        </tbody>
    </table>

    <h2>3. Pourcentages</h2>

    <table class="percentage">
        <tr>
            <td>
                <strong>Rendez-vous acceptés :</strong>
                {{ $acceptedPercentage }} %
            </td>

            <td>
                <strong>Rendez-vous refusés :</strong>
                {{ $refusedPercentage }} %
            </td>
        </tr>
    </table>

    <h2>4. Nombre de rendez-vous par mois ({{ $year }})</h2>

    <table class="statistics">
        <thead>
            <tr>
                <th>Mois</th>
                <th>Nombre de rendez-vous</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($monthlyStatistics as $statistic)
                <tr>
                    <td>{{ $statistic['month'] }}</td>
                    <td>{{ $statistic['total'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        RDV École - Rapport généré automatiquement
    </div>

</body>
</html>
