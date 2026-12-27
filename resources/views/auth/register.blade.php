<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | RDV École</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F7F9F7;
            color: #263B35;
            min-height: 100vh;
        }

        header {
            padding: 22px 8%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #E1EEE8;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #477C69;
            font-size: 24px;
        }

        .logo h2 {
            font-size: 21px;
            font-weight: 800;
        }

        .logo span {
            color: #5D927D;
        }

        .back-link {
            text-decoration: none;
            color: #477C69;
            font-weight: 600;
            font-size: 14px;
        }

        main {
            padding: 50px 20px;
            display: flex;
            justify-content: center;
        }

        .register-container {
            width: 100%;
            max-width: 720px;
            background: white;
            padding: 42px;
            border-radius: 22px;
            box-shadow: 0 10px 40px rgba(40, 75, 55, 0.06);
        }

        .register-icon {
            width: 58px;
            height: 58px;
            background: #E7F0EA;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 22px;
        }

        h1 {
            font-size: 29px;
            margin-bottom: 10px;
        }

        .description {
            color: #829088;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 16px;
            color: #477C69;
            margin: 25px 0 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #E8EEEA;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DDE6E0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #5D927D;
            box-shadow: 0 0 0 3px rgba(93, 146, 125, 0.12);
        }

        .error {
            color: #D9534F;
            font-size: 12px;
            margin-top: 7px;
        }

        .register-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #477C69;
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 28px;
            transition: 0.3s;
        }

        .register-button:hover {
            background: #365F50;
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            color: #829088;
            font-size: 13px;
        }

        .login-link a {
            color: #477C69;
            font-weight: 700;
            text-decoration: none;
        }

        footer {
            padding: 22px;
            text-align: center;
            color: #89958E;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .register-container {
                padding: 28px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">
            <div class="logo-icon">▦</div>
            <h2>RDV <span>École</span></h2>
        </div>

        <a href="{{ route('welcome') }}" class="back-link">
            ← Retour à l'accueil
        </a>
    </header>

    <main>
        <div class="register-container">

            <div class="register-icon">👨‍🎓</div>

            <h1>Créer un compte étudiant</h1>

            <p class="description">
                Remplissez les informations suivantes pour créer
                votre compte sur la plateforme RDV École.
            </p>

            @if ($errors->any())
                <div class="error" style="margin-bottom: 20px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <h3 class="section-title">Informations personnelles</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="name">Nom complet *</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Votre nom complet"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Adresse e-mail *</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="exemple@email.com"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="telephone">Téléphone</label>
                        <input
                            type="text"
                            id="telephone"
                            name="telephone"
                            value="{{ old('telephone') }}"
                            placeholder="Votre numéro de téléphone"
                        >
                    </div>

                    <div class="form-group">
                        <label for="adresse">Adresse</label>
                        <input
                            type="text"
                            id="adresse"
                            name="adresse"
                            value="{{ old('adresse') }}"
                            placeholder="Votre adresse"
                        >
                    </div>

                </div>

                <h3 class="section-title">Informations scolaires</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="matricule">Matricule *</label>
                        <input
                            type="text"
                            id="matricule"
                            name="matricule"
                            value="{{ old('matricule') }}"
                            placeholder="Votre matricule"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="filiere">Filière *</label>
                        <input
                            type="text"
                            id="filiere"
                            name="filiere"
                            value="{{ old('filiere') }}"
                            placeholder="Votre filière"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="niveau">Niveau *</label>
                        <input
                            type="text"
                            id="niveau"
                            name="niveau"
                            value="{{ old('niveau') }}"
                            placeholder="Exemple : 1ère année"
                            required
                        >
                    </div>

                </div>

                <h3 class="section-title">Sécurité du compte</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="password">Mot de passe *</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimum 8 caractères"
                            required
                            autocomplete="new-password"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirmer le mot de passe *</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Confirmez votre mot de passe"
                            required
                            autocomplete="new-password"
                        >
                    </div>

                </div>

                <button type="submit" class="register-button">
                    Créer mon compte →
                </button>

            </form>

            <div class="login-link">
                Vous avez déjà un compte ?
                <a href="{{ route('login') }}">Se connecter</a>
            </div>

        </div>
    </main>

    <footer>
        © {{ date('Y') }} RDV École. Tous droits réservés.
    </footer>

</body>
</html>
