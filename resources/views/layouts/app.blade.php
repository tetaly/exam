<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RH Manager')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="navbar">
        <a class="logo" href="{{ route('dashboard') }}">RH Manager</a>

        <nav>
            <a href="{{ route('dashboard') }}">Accueil</a>
            <a href="{{ route('departments.index') }}">Départements</a>
            <a href="{{ route('employees.index') }}">Employés</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout" type="submit">Déconnexion</button>
            </form>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
