<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @fonts
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="flex flex-col min-h-dvh">
    <header class="bg-sky-950 flex justify-between py-3 px-2">
        <div class="flex space-x-2"><!--LOGO-->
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
        <div class="hidden sm:flex justify-center items-center"><!--MENU-->
            @include('layouts.partials.menu')
        </div>
        <div class="flex space-x-2 items-center border-l px-2 border-l-white"><!--USUARIO-->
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
    <main class="flex-1 bg-gray-300 p-1 sm:p-4 md:p-8">
        @yield('content')
    </main>
</body>
</html>