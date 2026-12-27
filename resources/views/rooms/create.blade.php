@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Ajouter une salle')
@section('page-title', 'Ajouter une salle')
@section('page-subtitle', 'Ajoutez une nouvelle salle ou un bureau à l’établissement.')

@section('styles')
<style>
    .room-form-card {
        background: #fff;
        border: 1px solid #E8EEEA;
        border-radius: 16px;
        padding: 30px;
        max-width: 950px;
    }

    .room-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #354B50;
        margin-bottom: 22px;
        padding-bottom: 12px;
        border-bottom: 1px solid #EDF1EE;
    }

    .room-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .room-form-group {
        margin-bottom: 18px;
    }

    .room-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #354B50;
        margin-bottom: 9px;
    }

    .room-form-group label span {
        color: #C45D5D;
    }

    .room-form-group input,
    .room-form-group select {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E1E9E4;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: #354B50;
        background: #fff;
    }

    .room-form-group input:focus,
    .room-form-group select:focus {
        border-color: #477C69;
    }

    .room-error {
        color: #C45D5D;
        font-size: 12px;
        margin-top: 6px;
    }

    .room-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 15px;
        padding-top: 20px;
        border-top: 1px solid #EDF1EE;
    }

    .room-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        border: none;
    }

    .room-btn-primary {
        background: #477C69;
        color: white;
    }

    .room-btn-primary:hover {
        background: #365F50;
    }

    .room-btn-secondary {
        background: #EDF2EE;
        color: #64776D;
    }

    .room-btn-secondary:hover {
        background: #E1E9E3;
    }

    @media (max-width: 650px) {
        .room-form-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .room-form-card {
            padding: 20px;
        }

        .room-form-actions {
            flex-direction: column-reverse;
        }

        .room-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="room-form-card">

    <form action="{{ route('rooms.store') }}" method="POST">
        @csrf

        <h2 class="room-section-title">
            Informations de la salle
        </h2>

        <div class="room-form-grid">

            <div class="room-form-group">
                <label>Nom de la salle <span>*</span></label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Ex : Salle Informatique"
                    required
                >

                @error('name')
                    <p class="room-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="room-form-group">
                <label>Numéro de la salle <span>*</span></label>

                <input
                    type="text"
                    name="room_number"
                    value="{{ old('room_number') }}"
                    placeholder="Ex : B101"
                    required
                >

                @error('room_number')
                    <p class="room-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="room-form-group">
                <label>Capacité (personnes) <span>*</span></label>

                <input
                    type="number"
                    name="capacity"
                    value="{{ old('capacity', 1) }}"
                    min="1"
                    placeholder="Ex : 30"
                    required
                >

                @error('capacity')
                    <p class="room-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="room-form-group">
                <label>Type de salle <span>*</span></label>

                <select name="type" required>
                    <option value="">Choisir un type</option>

                    <option value="Bureau" {{ old('type') == 'Bureau' ? 'selected' : '' }}>
                        Bureau
                    </option>

                    <option value="Salle de réunion" {{ old('type') == 'Salle de réunion' ? 'selected' : '' }}>
                        Salle de réunion
                    </option>

                    <option value="Autre" {{ old('type') == 'Autre' ? 'selected' : '' }}>
                        Autre
                    </option>
                </select>

                @error('type')
                    <p class="room-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="room-form-group">
                <label>Disponibilité <span>*</span></label>

                <select name="is_available" required>
                    <option value="1" {{ old('is_available', '1') == '1' ? 'selected' : '' }}>
                        Disponible
                    </option>

                    <option value="0" {{ old('is_available') == '0' ? 'selected' : '' }}>
                        Indisponible
                    </option>
                </select>

                @error('is_available')
                    <p class="room-error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="room-form-actions">

            <a href="{{ route('rooms.index') }}" class="room-btn room-btn-secondary">
                Annuler
            </a>

            <button type="submit" class="room-btn room-btn-primary">
                Enregistrer la salle
            </button>

        </div>

    </form>

</div>

@endsection
