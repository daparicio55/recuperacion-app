<!DOCTYPE html>
<html lang="es">
<head>
    {{-- Configuración del documento y recursos compilados por Vite. --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @fonts
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="flex flex-col min-h-dvh">
    {{-- Encabezado compartido por las páginas que usan este layout. --}}
    <header class="bg-sky-950 flex justify-between py-3 px-2">
        {{-- Identidad visual y nombre del sistema. --}}
        <div class="flex space-x-2">
            <div>
                <div class="bg-sky-600 text-white rounded-full px-2 py-4">
                    <i class="fa-solid fa-graduation-cap fa-2xl"></i>
                </div>
            </div>
            <div class="flex flex-col text-white justify-center">
                <div class="flex flex-col">
                    <h2 class="text-2xl">SIAD</h2>
                    <span class="text-xs hidden sm:block">Sistema de Administración</span>
                </div>
            </div>
        </div>
        {{-- Menú de navegación: se oculta en pantallas pequeñas. --}}
        <div class="hidden sm:flex justify-center items-center">
            @include('layouts.partials.menu')
        </div>
        {{-- Información del usuario que inició sesión. --}}
        <div class="flex space-x-2 items-center border-l px-2 border-l-white">
            <div>
                <div class="bg-white rounded-full px-1 py-1">
                    <i class="fa-solid fa-user fa-lg text-gray-500"></i>
                </div>
            </div>
            <div class="flex flex-col text-white">
                <h3 class="text-sm">Davis Aparicio</h3>
                <span class="text-xs">Administrador</span>
            </div>
            <div class="text-white">
                <i class="fa-solid fa-chevron-down fa-xs"></i>
            </div>
        </div>
    </header>
    {{-- Cada vista hija inserta aquí su contenido con @section('content'). --}}
    <main class="flex-1 bg-gray-300 p-1 sm:p-4 md:p-8">
        @yield('content')
    </main>
</body>
</html>
