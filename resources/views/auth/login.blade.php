<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | RDV École</title>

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
            display: flex;
            flex-direction: column;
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
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 42px;
            border-radius: 22px;
            box-shadow: 0 10px 40px rgba(40, 75, 55, 0.06);
        }

        .login-icon {
            width: 58px;
            height: 58px;
            background: #E7F0EA;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 24px;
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

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #DDE6E0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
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

        .success {
            background: #E7F5EC;
            color: #347653;
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .login-button {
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
            transition: 0.3s;
        }

        .login-button:hover {
            background: #365F50;
            transform: translateY(-2px);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #829088;
            font-size: 13px;
        }

        .register-link a {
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

        @media (max-width: 500px) {
            .login-container {
                padding: 28px 22px;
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
        <div class="login-container">

            <div class="login-icon">🔐</div>

            <h1>Bienvenue !</h1>

            <p class="description">
                Connectez-vous à votre compte pour gérer
                vos rendez-vous scolaires.
            </p>

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error" style="margin-bottom: 18px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="exemple@email.com"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Entrez votre mot de passe"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="login-button">
                    Se connecter →
                </button>
            </form>

            <div class="register-link">
                Vous n'avez pas encore de compte ?
                <a href="{{ route('register') }}">Créer un compte</a>
            </div>

        </div>
    </main>

    <footer>
        © {{ date('Y') }} RDV École. Tous droits réservés.
    </footer>

</body>
</html>
