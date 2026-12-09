<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @fonts
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    <header class="bg-sky-950 flex justify-between py-3 px-2">
        <div class="flex space-x-2"><!--LOGO-->
            <div>
                <div class="bg-sky-600 text-white rounded-full px-2 py-4">
                    <i class="fa-solid fa-graduation-cap fa-2xl"></i>
                </div>
            </div>
            <div class="flex flex-col text-white">
                <h2 class="text-2xl">SIAD</h2>
                <span class="text-xs">Sistema de Administración</span>
            </div>
        </div>
        <div class="flex justify-center items-center"><!--MENU-->
            <ul class="flex space-x-2 text-white">
                <li><a href="#" class="hover:bg-sky-600 px-3 py-2 rounded-lg"><i class="fa fa-home"></i>Inicio</a></li>
                <li><a href="#" class="hover:bg-sky-600 px-3 py-2 rounded-lg"><i class="fa-solid fa-layer-group"></i>Categorias</a></li>
                <li><a href="#" class="hover:bg-sky-600 px-3 py-2 rounded-lg"><i class="fa-brands fa-buromobelexperte"></i>Marcas</a></li>
            </ul>
        </div>
        <div class="flex space-x-2 items-center border-l px-2 border-l-white"><!--USUARIO-->
            <div>
                <div class="bg-white rounded-full px-1 py-1">
                    <i class="fa-solid fa-user fa-lg"></i>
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
    <main>

    </main>
</body>
</html>