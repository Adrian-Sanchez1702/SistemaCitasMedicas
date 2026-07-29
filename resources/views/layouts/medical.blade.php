<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema de Citas Médicas')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <x-logo class="sidebar-logo"/>
                <span class="sidebar-brand">Sistema de<br>Citas Médicas</span>
            </div>

            @yield('sidebar')

            <div class="sidebar-waves">
                <svg viewBox="0 0 240 120" preserveAspectRatio="none">
                    <path d="M0,120 L0,60 Q60,30 120,70 T240,50 L240,120 Z" fill="#b8d9f5" opacity="0.4"/>
                    <path d="M0,120 L0,80 Q40,60 100,90 T240,75 L240,120 Z" fill="#7ab8e8" opacity="0.3"/>
                </svg>
            </div>
        </aside>

        <main class="main-content">
            <div class="main-waves-top">
                <svg viewBox="0 0 200 120" preserveAspectRatio="none">
                    <path d="M0,0 Q50,40 100,20 T200,30 L200,0 Z" fill="#e3f0fc" opacity="0.6"/>
                </svg>
            </div>

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
