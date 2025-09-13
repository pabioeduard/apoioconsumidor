<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Apoio do Consumidor')</title>
    <link rel="stylesheet" href="/assets/colors.css">
    <link rel="stylesheet" href="/assets/style-dashboard.css">

    @stack('styles')
</head>
<body>
    @include('includes.header') 

    <main class="container">
        @yield('content')
    </main>

    @include('includes.footer')
    @stack('scripts')
</body>
</html>