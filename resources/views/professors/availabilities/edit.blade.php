<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une disponibilité | RDV École</title>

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
            max-width: 750px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(53, 75, 80, 0.05);
        }

        h1 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #82918D;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 22px;
            color: #477C69;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #E2E9E5;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            color: #354B50;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #477C69;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox-group input {
            width: 17px;
            height: 17px;
            accent-color: #477C69;
        }

        .checkbox-group label {
            margin: 0;
            font-weight: 500;
        }

        .error {
            color: #C44C4C;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #FCE8E8;
            color: #A33D3D;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 13px 22px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-primary {
            background: #477C69;
            color: white;
        }

        .btn-secondary {
            background: #EDF2EF;
            color: #354B50;
        }

        @media (max-width: 550px) {
            .card {
                padding: 23px;
            }

            .buttons .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <a href="{{ route('professor.availabilities.index') }}" class="back-link">
            ← Retour aux disponibilités
        </a>

        <h1>Modifier une disponibilité</h1>

        <p class="subtitle">
            Modifiez le jour et les horaires de votre disponibilité.
        </p>

        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            action="{{ route('professor.availabilities.update', $availability) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="day_of_week">Jour de la semaine</label>

                <select name="day_of_week" id="day_of_week" required>

                    <option value="">Choisir un jour</option>

                    <option value="1" {{ old('day_of_week', $availability->day_of_week) == '1' ? 'selected' : '' }}>Lundi</option>

                    <option value="2" {{ old('day_of_week', $availability->day_of_week) == '2' ? 'selected' : '' }}>Mardi</option>

                    <option value="3" {{ old('day_of_week', $availability->day_of_week) == '3' ? 'selected' : '' }}>Mercredi</option>

                    <option value="4" {{ old('day_of_week', $availability->day_of_week) == '4' ? 'selected' : '' }}>Jeudi</option>

                    <option value="5" {{ old('day_of_week', $availability->day_of_week) == '5' ? 'selected' : '' }}>Vendredi</option>

                    <option value="6" {{ old('day_of_week', $availability->day_of_week) == '6' ? 'selected' : '' }}>Samedi</option>

                    <option value="0" {{ old('day_of_week', $availability->day_of_week) == '0' ? 'selected' : '' }}>Dimanche</option>

                </select>

                @error('day_of_week')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="start_time">Heure de début</label>

                <input
                    type="time"
                    id="start_time"
                    name="start_time"
                    value="{{ old('start_time', \Carbon\Carbon::parse($availability->start_time)->format('H:i')) }}"
                    required
                >

                @error('start_time')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="end_time">Heure de fin</label>

                <input
                    type="time"
                    id="end_time"
                    name="end_time"
                    value="{{ old('end_time', \Carbon\Carbon::parse($availability->end_time)->format('H:i')) }}"
                    required
                >

                @error('end_time')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group checkbox-group">

                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $availability->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                >

                <label for="is_active">Disponibilité active</label>

            </div>

            <div class="buttons">

                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>

                <a
                    href="{{ route('professor.availabilities.index') }}"
                    class="btn btn-secondary"
                >
                    Annuler
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
