@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Modifier un service')
@section('page-title', 'Modifier un service administratif')
@section('page-subtitle', 'Modifiez les informations de ce service.')

@section('styles')
<style>
    .service-form-container {
        max-width: 850px;
    }

    .service-form-card {
        background: white;
        padding: 30px;
        border-radius: 16px;
        border: 1px solid #E8EEEA;
    }

    .service-form-group {
        margin-bottom: 20px;
    }

    .service-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #354B50;
        margin-bottom: 8px;
    }

    .service-form-group input,
    .service-form-group textarea,
    .service-form-group select {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E1E9E3;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        background: white;
        color: #354B50;
    }

    .service-form-group input:focus,
    .service-form-group textarea:focus,
    .service-form-group select:focus {
        border-color: #477C69;
    }

    .service-form-group textarea {
        min-height: 110px;
        resize: vertical;
    }

    .service-error {
        color: #C45D5D;
        font-size: 12px;
        margin-top: 6px;
    }

    .service-form-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #EDF1EE;
    }

    .service-btn {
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
    }

    .service-btn-primary {
        background: #477C69;
        color: white;
    }

    .service-btn-primary:hover {
        background: #365F50;
    }

    .service-btn-secondary {
        background: #EDF2EE;
        color: #52685E;
    }

    .service-btn-secondary:hover {
        background: #E1E9E3;
    }

    @media(max-width: 600px) {
        .service-form-card {
            padding: 20px;
        }

        .service-form-buttons {
            flex-direction: column;
        }

        .service-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="service-form-container">

    <div class="service-form-card">

        <form
            action="{{ route('administrative-services.update', $administrativeService) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="service-form-group">
                <label for="name">Nom du service *</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $administrativeService->name) }}"
                    required
                >

                @error('name')
                    <p class="service-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="service-form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                >{{ old('description', $administrativeService->description) }}</textarea>

                @error('description')
                    <p class="service-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="service-form-group">
                <label for="location">Localisation</label>

                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location', $administrativeService->location) }}"
                >

                @error('location')
                    <p class="service-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="service-form-group">
                <label for="telephone">Téléphone</label>

                <input
                    type="text"
                    id="telephone"
                    name="telephone"
                    value="{{ old('telephone', $administrativeService->telephone) }}"
                >

                @error('telephone')
                    <p class="service-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="service-form-group">
                <label for="email">Adresse email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $administrativeService->email) }}"
                >

                @error('email')
                    <p class="service-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="service-form-group">
                <label for="is_active">Statut *</label>

                <select id="is_active" name="is_active" required>

                    <option
                        value="1"
                        {{ old('is_active', (string) $administrativeService->is_active) == '1' ? 'selected' : '' }}
                    >
                        Actif
                    </option>

                    <option
                        value="0"
                        {{ old('is_active', (string) $administrativeService->is_active) == '0' ? 'selected' : '' }}
                    >
                        Inactif
                    </option>

                </select>

                @error('is_active')
                    <p class="service-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="service-form-buttons">

                <button type="submit" class="service-btn service-btn-primary">
                    Enregistrer les modifications
                </button>

                <a
                    href="{{ route('administrative-services.index') }}"
                    class="service-btn service-btn-secondary"
                >
                    Annuler
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
