@extends('layouts.main')
@section('content')
{{-- Panel para editar la categoría seleccionada. --}}
<div class="max-w-7xl mx-auto bg-white rounded-md shadow-2xl p-3 space-y-2">
    <h2 class="p-2 bg-sky-950 rounded-lg text-white text-xl">Editar categoria</h2>
    {{-- Regresa al listado sin enviar el formulario. --}}
    <div class="py-3 flex justify-between">
        <a href="{{ route('categorias.index') }}" class="bg-red-800 hover:bg-red-700 text-white text-sm px-3 py-2 rounded-lg">
            <i class="fa-solid fa-chevron-left"></i> Regresar
        </a>        
    </div>
    <h3 class="text-sky-950 font-extrabold border-b">Datos de la categoria</h3>
    {{-- Envía los cambios a la ruta de actualización de esta categoría. --}}
    <form action="{{ route('categorias.update',$categoria->id) }}" method="post" class="grid grid-cols-1 sm:grid-cols-2 p-5 gap-3">
        {{-- Token de seguridad que protege el formulario contra solicitudes CSRF. --}}
        @csrf
        {{-- Simula el método PUT, ya que los formularios HTML solo envían GET o POST. --}}
        @method('PUT')
        <div>
            <label class="text-sm">Nombre de la categoria</label>
        </div>
        <div>
            {{-- Muestra el nombre actual para que pueda modificarse. --}}
            <input type="text" class="border-olive-700 rounded-sm ring-1 focus:ring-olive-900 w-full px-2 text-sm" name="nombre" value="{{ $categoria->nombre }}" >
        </div>
        <div class="sm:col-span-2 flex justify-end mt-4">
            {{-- Envía el formulario para guardar los cambios. --}}
            <button type="submit" class="bg-sky-950 text-white px-3 py-2 rounded-lg text-sm">
                <i class="fa-regular fa-floppy-disk"></i> Actualizar
            </button>
        </div>
    </form>
</div>
@endsection
