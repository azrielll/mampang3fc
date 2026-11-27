<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mampang 3 FC')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @yield('head')
</head>
<body>
    @yield('content')

    @yield('scripts')
</body>
</html>