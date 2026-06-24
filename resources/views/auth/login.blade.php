<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - RH Manager</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-page">
    <div class="login-box">
        <h1>RH Manager</h1>
        <p>Connectez-vous pour gérer le personnel.</p>

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}">
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password">
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1">
                Se souvenir de moi
            </label>

            <button class="btn full" type="submit">Se connecter</button>
        </form>

        <div class="demo-account">
            <strong>Compte de démonstration</strong><br>
            admin@rh-manager.ma<br>
            Mot de passe : password
        </div>
    </div>
</body>
</html>
