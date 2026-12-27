@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Ajouter un rendez-vous')
@section('page-title', 'Ajouter un rendez-vous')
@section('page-subtitle', 'Remplissez les informations pour créer un nouveau rendez-vous.')

@section('styles')
<style>
    .appointment-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .appointment-card {
        background: white;
        padding: 30px;
        border-radius: 16px;
        border: 1px solid #E8EEEA;
        box-shadow: 0 4px 20px rgba(0,0,0,.03);
    }

    .appointment-card h2 {
        font-size: 20px;
        margin-bottom: 8px;
        color: #354B50;
    }

    .subtitle {
        color: #84928B;
        font-size: 13px;
        margin-bottom: 28px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #354B50;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #E2E9E4;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        background: white;
        color: #354B50;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #477C69;
        box-shadow: 0 0 0 3px rgba(71,124,105,.08);
    }

    .form-group textarea {
        min-height: 110px;
        resize: vertical;
    }

    .error {
        color: #C65D5D;
        font-size: 12px;
        margin-top: 6px;
    }

    .hint {
        color: #84928B;
        font-size: 12px;
        margin-top: 2px;
    }

    .buttons {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 12px 20px;
        border-radius: 9px;
        border: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }

    .btn-primary {
        background: #477C69;
        color: white;
    }

    .btn-primary:hover {
        background: #35664D;
    }

    .btn-secondary {
        background: #EDF2EE;
        color: #52685E;
    }

    .btn-secondary:hover {
        background: #DCEBE2;
    }

    @media(max-width: 650px) {
        .appointment-card {
            padding: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .full {
            grid-column: auto;
        }

        .buttons {
            flex-direction: column;
        }

        .buttons .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="appointment-container">

    <div class="appointment-card">

        <h2>Ajouter un rendez-vous</h2>

        <p class="subtitle">
            Remplissez les informations pour créer un nouveau rendez-vous.
        </p>

        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group full">
                    <label for="student_id">Étudiant *</label>

                    <select id="student_id" name="student_id" required>
                        <option value="">Choisir un étudiant</option>

                        @foreach($students as $student)
                            <option
                                value="{{ $student->id }}"
                                {{ old('student_id') == $student->id ? 'selected' : '' }}
                            >
                                {{ $student->user?->name ?? 'Étudiant' }}
                                — {{ $student->matricule }}
                            </option>
                        @endforeach
                    </select>

                    @error('student_id')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="professor_id">Professeur</label>

                    <select id="professor_id" name="professor_id">
                        <option value="">Choisir un professeur</option>

                        @foreach($professors as $professor)
                            <option
                                value="{{ $professor->id }}"
                                {{ old('professor_id') == $professor->id ? 'selected' : '' }}
                            >
                                {{ $professor->user?->name ?? 'Professeur' }}
                            </option>
                        @endforeach
                    </select>

                    @error('professor_id')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="administrative_service_id">
                        Service administratif
                    </label>

                    <select
                        id="administrative_service_id"
                        name="administrative_service_id"
                    >
                        <option value="">Choisir un service</option>

                        @foreach($services as $service)
                            <option
                                value="{{ $service->id }}"
                                {{ old('administrative_service_id') == $service->id ? 'selected' : '' }}
                            >
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('administrative_service_id')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group full">
                    <p class="hint">
                        Choisissez un professeur ou un service administratif.
                        Un seul des deux est nécessaire.
                    </p>
                </div>

                <div class="form-group full">
                    <label for="room_id">Salle</label>

                    <select id="room_id" name="room_id">
                        <option value="">Aucune salle sélectionnée</option>

                        @foreach($rooms as $room)
                            <option
                                value="{{ $room->id }}"
                                {{ old('room_id') == $room->id ? 'selected' : '' }}
                            >
                                {{ $room->name }} — {{ $room->room_number }}
                            </option>
                        @endforeach
                    </select>

                    @error('room_id')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="appointment_date">Date *</label>

                    <input
                        type="date"
                        id="appointment_date"
                        name="appointment_date"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('appointment_date') }}"
                        required
                    >

                    @error('appointment_date')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="subject">Sujet du rendez-vous *</label>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        value="{{ old('subject') }}"
                        placeholder="Ex : Demande d'information"
                        required
                    >

                    @error('subject')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="start_time">Heure de début *</label>

                    <input
                        type="time"
                        id="start_time"
                        name="start_time"
                        value="{{ old('start_time') }}"
                        required
                    >

                    @error('start_time')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_time">Heure de fin *</label>

                    <input
                        type="time"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time') }}"
                        required
                    >

                    @error('end_time')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Ajoutez des informations complémentaires..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="buttons">

                <button type="submit" class="btn btn-primary">
                    Enregistrer le rendez-vous
                </button>

                <a
                    href="{{ route('appointments.index') }}"
                    class="btn btn-secondary"
                >
                    Annuler
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
