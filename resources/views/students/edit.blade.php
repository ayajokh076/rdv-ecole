@extends(auth()->user()->role?->name === 'Super Admin' ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Modifier un étudiant')
@section('page-title', 'Modifier un étudiant')
@section('page-subtitle', 'Modifiez les informations personnelles et académiques de l’étudiant.')

@section('styles')
<style>
    .student-form-container {
        max-width: 950px;
    }

    .student-form-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        border: 1px solid #E8EEEA;
    }

    .student-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #354B50;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #EDF1EE;
    }

    .student-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .student-form-group {
        margin-bottom: 18px;
    }

    .student-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #354B50;
        margin-bottom: 9px;
    }

    .student-form-group label span {
        color: #C45D5D;
    }

    .student-form-group input,
    .student-form-group textarea {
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

    .student-form-group input:focus,
    .student-form-group textarea:focus {
        border-color: #477C69;
    }

    .student-form-group textarea {
        resize: vertical;
        min-height: 95px;
    }

    .student-full {
        grid-column: 1 / -1;
    }

    .student-error {
        color: #C45D5D;
        font-size: 12px;
        margin-top: 6px;
    }

    .student-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 15px;
        padding-top: 20px;
        border-top: 1px solid #EDF1EE;
    }

    .student-btn {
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

    .student-btn-primary {
        background: #477C69;
        color: white;
    }

    .student-btn-primary:hover {
        background: #365F50;
    }

    .student-btn-secondary {
        background: #EDF2EE;
        color: #64776D;
    }

    @media(max-width: 600px) {
        .student-form-grid {
            grid-template-columns: 1fr;
        }

        .student-full {
            grid-column: auto;
        }

        .student-form-card {
            padding: 20px;
        }

        .student-form-actions {
            flex-direction: column;
        }

        .student-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="student-form-container">

    <div class="student-form-card">

        <form action="{{ route('students.update', $student) }}" method="POST">

            @csrf
            @method('PUT')

            <h2 class="student-section-title">
                Informations personnelles
            </h2>

            <div class="student-form-grid">

                <div class="student-form-group">
                    <label>Nom complet <span>*</span></label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $student->user->name) }}"
                        required
                    >

                    @error('name')
                        <p class="student-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-form-group">
                    <label>Adresse email <span>*</span></label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $student->user->email) }}"
                        required
                    >

                    @error('email')
                        <p class="student-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-form-group">
                    <label>Téléphone</label>

                    <input
                        type="text"
                        name="telephone"
                        value="{{ old('telephone', $student->telephone) }}"
                    >

                    @error('telephone')
                        <p class="student-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-form-group">
                    <label>Matricule <span>*</span></label>

                    <input
                        type="text"
                        name="matricule"
                        value="{{ old('matricule', $student->matricule) }}"
                        required
                    >

                    @error('matricule')
                        <p class="student-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-form-group">
                    <label>Filière <span>*</span></label>

                    <input
                        type="text"
                        name="filiere"
                        value="{{ old('filiere', $student->filiere) }}"
                        required
                    >

                    @error('filiere')
                        <p class="student-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-form-group">
                    <label>Niveau <span>*</span></label>

                    <input
                        type="text"
                        name="niveau"
                        value="{{ old('niveau', $student->niveau) }}"
                        required
                    >

                    @error('niveau')
                        <p class="student-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="student-form-group student-full">
                    <label>Adresse</label>

                    <textarea name="adresse">{{ old('adresse', $student->adresse) }}</textarea>

                    @error('adresse')
                        <p class="student-error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="student-form-actions">

                <a href="{{ route('students.index') }}" class="student-btn student-btn-secondary">
                    Annuler
                </a>

                <button type="submit" class="student-btn student-btn-primary">
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
