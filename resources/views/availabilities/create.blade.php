@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')
@section('title', 'Ajouter une disponibilité')
@section('page-title', 'Ajouter une disponibilité')
@section('page-subtitle', 'Définissez les jours et les horaires disponibles du professeur.')

@section('styles')
<style>
    .breadcrumb {
        color: #91A29A;
        font-size: 12px;
        margin-bottom: 22px;
    }

    .breadcrumb a {
        color: #477C69;
        text-decoration: none;
        font-weight: 700;
    }

    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h1 {
        font-size: 25px;
        font-weight: 800;
        color: #354B50;
    }

    .page-heading p {
        margin-top: 7px;
        color: #91A29A;
        font-size: 13px;
    }

    .form-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 15px;
        overflow: hidden;
        max-width: 850px;
    }

    .card-header {
        padding: 25px 30px;
        background: #E8F1EC;
        border-bottom: 1px solid #DCE9E1;
    }

    .card-header h2 {
        color: #477C69;
        font-size: 17px;
        font-weight: 800;
    }

    .card-header p {
        margin-top: 6px;
        color: #718A7E;
        font-size: 12px;
    }

    .card-body {
        padding: 30px;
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

    .btn-secondary:hover {
        background: #E5EBE6;
    }

    @media (max-width: 600px) {
        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .card-header,
        .card-body {
            padding: 22px;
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

<div class="breadcrumb">
    <a href="{{ route('availabilities.index') }}">Disponibilités</a>
    / Ajouter
</div>

<div class="page-heading">
    <h1>Ajouter une disponibilité</h1>
    <p>Définissez les jours et les horaires disponibles du professeur.</p>
</div>

<div class="form-card">

    <div class="card-header">
        <h2>Informations de disponibilité</h2>
        <p>Veuillez remplir les informations ci-dessous.</p>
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

        <form action="{{ route('availabilities.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="professor_id">
                    Professeur <span class="required">*</span>
                </label>

                <select name="professor_id" id="professor_id" required>
                    <option value="">Sélectionner un professeur</option>

                    @foreach($professors as $professor)
                        <option
                            value="{{ $professor->id }}"
                            {{ old('professor_id') == $professor->id ? 'selected' : '' }}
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
                    <option value="0" {{ old('day_of_week') == '0' ? 'selected' : '' }}>Dimanche</option>
                    <option value="1" {{ old('day_of_week') == '1' ? 'selected' : '' }}>Lundi</option>
                    <option value="2" {{ old('day_of_week') == '2' ? 'selected' : '' }}>Mardi</option>
                    <option value="3" {{ old('day_of_week') == '3' ? 'selected' : '' }}>Mercredi</option>
                    <option value="4" {{ old('day_of_week') == '4' ? 'selected' : '' }}>Jeudi</option>
                    <option value="5" {{ old('day_of_week') == '5' ? 'selected' : '' }}>Vendredi</option>
                    <option value="6" {{ old('day_of_week') == '6' ? 'selected' : '' }}>Samedi</option>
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
                        value="{{ old('start_time') }}"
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
                        value="{{ old('end_time') }}"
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
                        {{ old('is_active', '1') ? 'checked' : '' }}
                    >

                    <label for="is_active">Disponibilité active</label>
                </div>
            </div>

            <div class="form-actions">

                <a href="{{ route('availabilities.index') }}" class="btn btn-secondary">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    Enregistrer la disponibilité
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
