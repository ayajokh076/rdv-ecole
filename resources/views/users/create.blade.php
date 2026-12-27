@extends('layouts.superadmin')

@section('title', 'Ajouter un utilisateur')
@section('page-title', 'Ajouter un utilisateur')
@section('page-subtitle', 'Créer un nouveau compte administrateur.')

@section('styles')
<style>
    .form-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 14px;
        padding: 28px;
        max-width: 850px;
    }

    .form-card h2 {
        font-size: 19px;
        margin-bottom: 22px;
        color: #354B50;
    }

    .info {
        background: #edf2ff;
        color: #5369a9;
        padding: 14px 16px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 22px;
        line-height: 1.6;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 700;
        color: #354B50;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E1E7E3;
        border-radius: 9px;
        outline: none;
        font-size: 13px;
        background: white;
        color: #354B50;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #477C69;
    }

    .error {
        color: #d34c4c;
        font-size: 12px;
    }

    .actions {
        display: flex;
        gap: 10px;
        margin-top: 28px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        font-family: inherit;
    }

    .btn-primary {
        background: #477C69;
        color: white;
    }

    .btn-primary:hover {
        background: #365F50;
    }

    .btn-secondary {
        background: #EEF1EF;
        color: #53676B;
    }

    .btn-secondary:hover {
        background: #E1E7E3;
    }

    @media(max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .form-card {
            padding: 20px;
        }

        .actions .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="form-card">

    <h2>Informations du compte</h2>

    <div class="info">
        Cette page permet de créer uniquement des comptes Admin et Super Admin.
        Les comptes étudiants et professeurs se créent depuis leurs pages de gestion.
    </div>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group full">
                <label for="name">Nom complet</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nom complet"
                    required
                >
                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full">
                <label for="email">Adresse email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="exemple@email.com"
                    required
                >
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full">
                <label for="role_id">Rôle</label>
                <select id="role_id" name="role_id" required>
                    <option value="">Choisir un rôle</option>

                    @foreach($roles as $role)
                        <option
                            value="{{ $role->id }}"
                            {{ old('role_id') == $role->id ? 'selected' : '' }}
                        >
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>

                @error('role_id')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimum 8 caractères"
                    required
                >
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirmer le mot de passe"
                    required
                >
            </div>

        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">
                Créer le compte
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Annuler
            </a>
        </div>

    </form>

</div>

@endsection
