@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Modifier une disponibilité')
@section('page-title', 'Modifier une disponibilité')
@section('page-subtitle', 'Modifiez les jours et les horaires du professeur.')

@section('styles')
<style>
    .edit-container {
        max-width: 850px;
        margin: auto;
    }

    .back {
        display: inline-block;
        margin-bottom: 22px;
        color: #477C69;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .card {
        background: white;
        border: 1px solid #E8ECE9;
        border-radius: 18px;
        overflow: hidden;
    }

    .card-header {
        padding: 28px 32px;
        background: #E1EEE8;
    }

    .card-header h1 {
        font-size: 24px;
        font-weight: 800;
        color: #354B50;
    }

    .card-header p {
        margin-top: 7px;
        color: #648075;
        font-size: 13px;
    }

    .card-body {
        padding: 32px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        font-size: 13px;
        font-weight: 700;
    }

    .required {
        color: #C75B55;
    }

    .form-group input:not([type="checkbox"]),
    .form-group select {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E1E7E3;
        border-radius: 9px;
        background: white;
        font-family: inherit;
        font-size: 13px;
        color: #354B50;
        outline: none;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #477C69;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
    }

    .checkbox-group input {
        width: 17px;
        height: 17px;
        accent-color: #477C69;
    }

    .checkbox-group label {
        margin: 0;
        color: #53676B;
        font-weight: 500;
    }

    .error {
        color: #B94C47;
        font-size: 12px;
        margin-top: 7px;
    }

    .alert {
        background: #FCE8E7;
        color: #A33F3A;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 23px;
        border-top: 1px solid #EDF0ED;
    }

    .btn {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        border: none;
    }

    .btn-primary {
        background: #477C69;
        color: white;
    }

    .btn-primary:hover {
        background: #365F50;
    }

    .btn-secondary {
        background: #F0F3F0;
        color: #53676B;
    }

    @media (max-width: 600px) {
        .card-header,
        .card-body {
            padding: 22px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            text-align: center;
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="edit-container">

    <a href="{{ route('availabilities.index') }}" class="back">
        ← Retour aux disponibilités
    </a>

    <div class="card">

        <div class="card-header">
            <h1>Modifier une disponibilité</h1>
            <p>Modifiez les jours et les horaires du professeur.</p>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert">
                    <strong>Veuillez corriger les erreurs suivantes :</strong>

                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form
                action="{{ route('availabilities.update', $availability) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label for="professor_id">
                        Professeur <span class="required">*</span>
                    </label>

                    <select name="professor_id" id="professor_id" required>

                        <option value="">Sélectionner un professeur</option>

                        @foreach($professors as $professor)

                            <option
                                value="{{ $professor->id }}"
                                {{ old('professor_id', $availability->professor_id) == $professor->id ? 'selected' : '' }}
                            >
                                {{ $professor->user->name ?? 'Professeur sans nom' }}
                                — {{ $professor->specialite }}
                            </option>

                        @endforeach

                    </select>

                    @error('professor_id')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="day_of_week">
                        Jour de la semaine <span class="required">*</span>
                    </label>

                    <select name="day_of_week" id="day_of_week" required>

                        <option value="">Sélectionner un jour</option>

                        <option value="0" {{ old('day_of_week', $availability->day_of_week) == '0' ? 'selected' : '' }}>Dimanche</option>
                        <option value="1" {{ old('day_of_week', $availability->day_of_week) == '1' ? 'selected' : '' }}>Lundi</option>
                        <option value="2" {{ old('day_of_week', $availability->day_of_week) == '2' ? 'selected' : '' }}>Mardi</option>
                        <option value="3" {{ old('day_of_week', $availability->day_of_week) == '3' ? 'selected' : '' }}>Mercredi</option>
                        <option value="4" {{ old('day_of_week', $availability->day_of_week) == '4' ? 'selected' : '' }}>Jeudi</option>
                        <option value="5" {{ old('day_of_week', $availability->day_of_week) == '5' ? 'selected' : '' }}>Vendredi</option>
                        <option value="6" {{ old('day_of_week', $availability->day_of_week) == '6' ? 'selected' : '' }}>Samedi</option>

                    </select>

                    @error('day_of_week')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label for="start_time">
                            Heure de début <span class="required">*</span>
                        </label>

                        <input
                            type="time"
                            name="start_time"
                            id="start_time"
                            value="{{ old('start_time', \Carbon\Carbon::parse($availability->start_time)->format('H:i')) }}"
                            required
                        >

                        @error('start_time')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label for="end_time">
                            Heure de fin <span class="required">*</span>
                        </label>

                        <input
                            type="time"
                            name="end_time"
                            id="end_time"
                            value="{{ old('end_time', \Carbon\Carbon::parse($availability->end_time)->format('H:i')) }}"
                            required
                        >

                        @error('end_time')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <div class="form-group">

                    <div class="checkbox-group">

                        <input
                            type="checkbox"
                            name="is_active"
                            id="is_active"
                            value="1"
                            {{ old('is_active', $availability->is_active) ? 'checked' : '' }}
                        >

                        <label for="is_active">
                            Disponibilité active
                        </label>

                    </div>

                </div>

                <div class="form-actions">

                    <a href="{{ route('availabilities.index') }}" class="btn btn-secondary">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Enregistrer les modifications
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
