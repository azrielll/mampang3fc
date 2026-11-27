<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mampang 3 FC') - Orang Tua</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @yield('head')
</head>
<body>
    <div class="app-wrapper">
        @include('layouts.partials.sidebar-orangtua')
        
        <div class="content-with-sidebar">
            @include('layouts.partials.topbar')
            
            <main class="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <div class="sidebar-overlay"></div>

    @yield('scripts')
</body>
</html>