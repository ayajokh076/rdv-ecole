<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes disponibilités | RDV École</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F7F8F6;
            color: #354B50;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .header p {
            color: #82918D;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-primary {
            background: #477C69;
            color: white;
        }

        .btn-primary:hover {
            background: #354B50;
        }

        .btn-back {
            background: #E7EEEA;
            color: #477C69;
        }

        .btn-edit {
            background: #DDEAE5;
            color: #477C69;
        }

        .btn-delete {
            background: #FCE8E8;
            color: #C44C4C;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #DDEAE5;
            color: #35634F;
        }

        .error {
            background: #FCE8E8;
            color: #A33D3D;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(53, 75, 80, 0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            padding: 16px 12px;
            color: #82918D;
            font-size: 12px;
            text-transform: uppercase;
            border-bottom: 1px solid #EDF0EE;
        }

        td {
            padding: 17px 12px;
            border-bottom: 1px solid #F0F2F0;
            font-size: 14px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .active {
            background: #DDEAE5;
            color: #477C69;
        }

        .inactive {
            background: #FCE8E8;
            color: #C44C4C;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .actions form {
            display: inline;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #82918D;
        }

        .empty p {
            margin-bottom: 18px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 15px;
            }

            .header h1 {
                font-size: 23px;
            }

            .header-actions {
                width: 100%;
                flex-direction: column;
            }

            .header-actions .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>Mes disponibilités</h1>
            <p>Consultez et gérez vos horaires de disponibilité.</p>
        </div>

        <div class="header-actions">

            <a href="{{ route('dashboard.professeur') }}" class="btn btn-back">
                ← Tableau de bord
            </a>

            <a href="{{ route('professor.availabilities.create') }}" class="btn btn-primary">
                + Ajouter une disponibilité
            </a>

        </div>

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


    <div class="card">

        @if($availabilities->count() > 0)

            <table>

                <thead>
                    <tr>
                        <th>Jour</th>
                        <th>Heure de début</th>
                        <th>Heure de fin</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($availabilities as $availability)

                        <tr>

                            <td>
                                @switch($availability->day_of_week)
                                    @case(0)
                                        Dimanche
                                        @break
                                    @case(1)
                                        Lundi
                                        @break
                                    @case(2)
                                        Mardi
                                        @break
                                    @case(3)
                                        Mercredi
                                        @break
                                    @case(4)
                                        Jeudi
                                        @break
                                    @case(5)
                                        Vendredi
                                        @break
                                    @case(6)
                                        Samedi
                                        @break
                                @endswitch
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($availability->start_time)->format('H:i') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($availability->end_time)->format('H:i') }}
                            </td>

                            <td>
                                @if($availability->is_active)
                                    <span class="badge active">Active</span>
                                @else
                                    <span class="badge inactive">Inactive</span>
                                @endif
                            </td>

                            <td>

                                <div class="actions">

                                    <a
                                        href="{{ route('professor.availabilities.edit', $availability) }}"
                                        class="btn btn-edit"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="{{ route('professor.availabilities.destroy', $availability) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette disponibilité ?');"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Supprimer
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

            <div class="pagination">
                {{ $availabilities->links() }}
            </div>

        @else

            <div class="empty">

                <p>Vous n'avez pas encore ajouté de disponibilités.</p>

                <a
                    href="{{ route('professor.availabilities.create') }}"
                    class="btn btn-primary"
                >
                    Ajouter ma première disponibilité
                </a>

            </div>

        @endif

    </div>

</div>

</body>
</html>
