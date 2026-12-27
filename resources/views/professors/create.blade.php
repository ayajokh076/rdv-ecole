@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Ajouter un professeur')
@section('page-title', 'Ajouter un professeur')
@section('page-subtitle', 'Remplissez les informations pour créer un nouveau compte professeur.')

@section('styles')
<style>
    .form-card {
        background: white;
        border: 1px solid #E8EEEA;
        border-radius: 14px;
        padding: 30px;
        max-width: 950px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 800;
        color: #354B50;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #EDF1EE;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #354B50;
        margin-bottom: 9px;
    }

    .form-group label span {
        color: #C45D5D;
    }

    .form-group input {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E1E9E4;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: #354B50;
        background: white;
    }

    .form-group input:focus {
        border-color: #477C69;
    }

    .full {
        grid-column: 1 / -1;
    }

    .error {
        color: #C45D5D;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 15px;
        padding-top: 20px;
        border-top: 1px solid #EDF1EE;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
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
        background: #EDF2EE;
        color: #64776D;
    }

    .btn-secondary:hover {
        background: #DDE8E0;
    }

    .alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-error {
        background: #FCE8E7;
        color: #A33F3A;
    }

    @media (max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .full {
            grid-column: auto;
        }

        .form-card {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-card">

        <form action="{{ route('professors.store') }}" method="POST">
            @csrf

            <h2 class="section-title">Informations personnelles</h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nom complet <span>*</span></label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nom et prénom"
                        required
                    >
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Adresse email <span>*</span></label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="exemple@email.com"
                        required
                    >
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Téléphone</label>
                    <input
                        type="text"
                        name="telephone"
                        value="{{ old('telephone') }}"
                        placeholder="06XXXXXXXX"
                    >
                    @error('telephone')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Matricule <span>*</span></label>
                    <input
                        type="text"
                        name="matricule"
                        value="{{ old('matricule') }}"
                        placeholder="Ex : PROF2026001"
                        required
                    >
                    @error('matricule')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Spécialité <span>*</span></label>
                    <input
                        type="text"
                        name="specialite"
                        value="{{ old('specialite') }}"
                        placeholder="Ex : Informatique"
                        required
                    >
                    @error('specialite')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Département <span>*</span></label>
                    <input
                        type="text"
                        name="departement"
                        value="{{ old('departement') }}"
                        placeholder="Ex : Développement Digital"
                        required
                    >
                    @error('departement')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Bureau</label>
                    <input
                        type="text"
                        name="bureau"
                        value="{{ old('bureau') }}"
                        placeholder="Ex : Bureau B12"
                    >
                    @error('bureau')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <h2 class="section-title" style="margin-top:20px;">
                Informations du compte
            </h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>Mot de passe <span>*</span></label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Minimum 8 caractères"
                        required
                    >
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Confirmer le mot de passe <span>*</span></label>
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirmer le mot de passe"
                        required
                    >
                </div>

            </div>

            <div class="form-actions">

                <a href="{{ route('professors.index') }}" class="btn btn-secondary">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    Ajouter le professeur
                </button>

            </div>

        </form>

    </div>

@endsection
