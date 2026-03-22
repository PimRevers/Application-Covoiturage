<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Covoit Application')</title>
    @vite(['resources/css/app.css', 'resources/css/style.css', 'resources/js/app.js'])
</head>

<body class="@yield('body_class', 'page-employes')">
    @include('partials.header')

    <main class="page-employes-main">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>