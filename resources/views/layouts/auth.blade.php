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
    <div class="auth-page">
        <div class="auth-waves-left">
            <svg viewBox="0 0 400 500" preserveAspectRatio="none">
                <path d="M0,500 L0,200 Q100,150 200,250 T400,180 L400,500 Z" fill="#b8d9f5" opacity="0.5"/>
                <path d="M0,500 L0,280 Q120,220 220,320 T400,260 L400,500 Z" fill="#7ab8e8" opacity="0.4"/>
                <path d="M0,500 L0,350 Q80,300 180,380 T400,340 L400,500 Z" fill="#4a9ad4" opacity="0.3"/>
            </svg>
        </div>
        <div class="auth-ecg">
            <svg viewBox="0 0 500 80" preserveAspectRatio="none">
                <polyline points="0,40 40,40 50,40 60,10 70,70 80,40 120,40 130,40 140,20 150,60 160,40 200,40 210,40 220,15 230,65 240,40 280,40 290,40 300,25 310,55 320,40 360,40 370,40 380,30 390,50 400,40 500,40"
                    fill="none" stroke="#7ab8e8" stroke-width="2"/>
            </svg>
        </div>
        @yield('content')
    </div>
</body>
</html>
