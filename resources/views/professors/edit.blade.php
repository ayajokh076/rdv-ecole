@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Modifier un professeur')
@section('page-title', 'Modifier un professeur')
@section('page-subtitle', 'Modifiez les informations personnelles et professionnelles du professeur.')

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
        background: #FCE8E7;
        color: #A33F3A;
    }

    @media (max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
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
        <div class="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-card">

        <form action="{{ route('professors.update', $professor) }}" method="POST">

            @csrf
            @method('PUT')

            <h2 class="section-title">Informations personnelles</h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nom complet <span>*</span></label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $professor->user->name) }}"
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
                        value="{{ old('email', $professor->user->email) }}"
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
                        value="{{ old('telephone', $professor->telephone) }}"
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
                        value="{{ old('matricule', $professor->matricule) }}"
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
                        value="{{ old('specialite', $professor->specialite) }}"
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
                        value="{{ old('departement', $professor->departement) }}"
                        required
                    >
                    @error('departement')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Bureau</label>
                    <input
                        type="text"
                        name="bureau"
                        value="{{ old('bureau', $professor->bureau) }}"
                    >
                    @error('bureau')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="form-actions">

                <a href="{{ route('professors.index') }}" class="btn btn-secondary">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </div>

@endsection
