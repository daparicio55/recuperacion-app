@extends('layouts.main')
@section('content')
<div class="max-w-7xl mx-auto bg-white rounded-md shadow-2xl p-3 space-y-2">
    <h2 class="p-2 bg-sky-950 rounded-lg text-white text-xl">Editar Etiqueta</h2>
    {{-- Regresa al listado sin guardar cambios. --}}
    <div class="py-3 flex justify-between">
        <a href="{{ route('etiquetas.index') }}" class="bg-red-800 hover:bg-red-700 text-white text-sm px-3 py-2 rounded-lg">
            <i class="fa-solid fa-chevron-left"></i> Regresar
        </a>        
    </div>
    <h3 class="text-sky-950 font-extrabold border-b">Datos de la Etiqueta</h3>
    {{-- Envía los datos al método store para crear el registro. --}}
    <form action="{{ route('etiquetas.update',$etiqueta->id) }}" method="post" class="grid grid-cols-1 sm:grid-cols-2 p-5 gap-3">
        {{-- Token de seguridad que protege el formulario contra solicitudes CSRF. --}}
        @csrf
        @method('put')
        <div>
            <label class="text-sm">Nombre de la etiqueta</label>
        </div>
        <div>
            {{-- Campo donde se escribe el nombre de la categoría. --}}
            <input type="text" value="{{ $etiqueta->nombre }}" class="border-olive-700 rounded-sm ring-1 focus:ring-olive-900 w-full px-2 text-sm" name="nombre" >
        </div>
        <div>
            <label class="text-sm">Descripcion</label>
        </div>
        <div>
            {{-- Campo donde se escribe el nombre de la categoría. --}}
            <input type="text" value="{{ $etiqueta->descripcion }}" class="border-olive-700 rounded-sm ring-1 focus:ring-olive-900 w-full px-2 text-sm" name="descripcion" >
        </div>
        <div class="sm:col-span-2 flex justify-end mt-4">
            {{-- Envía el formulario para guardar la nueva categoría. --}}
            <button type="submit" class="bg-sky-950 text-white px-3 py-2 rounded-lg text-sm">
                <i class="fa-regular fa-floppy-disk"></i> Guardar
            </button>
        </div>
    </form>
</div>
@endsection