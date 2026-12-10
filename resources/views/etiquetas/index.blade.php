@extends('layouts.main')
@section('content')
    <div class="max-w-7xl mx-auto bg-white rounded-md shadow-2xl p-3 space-y-2">
        <h2 class="p-2 bg-sky-950 rounded-lg text-white text-xl">Etiquetas</h2>
        <div class="py-3 flex justify-between">
            <a href="{{ route('home') }}" class="bg-red-800 hover:bg-red-700 text-white text-sm px-3 py-2 rounded-lg">
                <i class="fa-solid fa-chevron-left"></i> Regresar
            </a>
            <a href="{{ route('etiquetas.create') }}" class="bg-sky-950 text-white px-3 py-2 rounded-lg text-sm">
                <i class="fa-solid fa-plus"></i> Nuevo
            </a>
        </div>
        @if(session('success'))
            <div>
                <span class="bg-green-200 rounded-lg text-green-950 border-green-800 px-3 py-1">
                    {{ session('success') }}
                </span>  
            </div>
        @endif
        <h3 class="text-sky-950 font-extrabold border-b">Etiquetas Registradas</h3>
        <div class="overflow-x-auto">
            <table class="w-full divide-gray-400 divide-y">
                <thead>
                    <th style="width: 50px;">ID</th>
                    <th class="text-left px-2">Nombre de la etiqueta</th>
                    <th class="text-left px-2">Descripcion</th>
                    <th style="width: 200px">Acciones</th>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    @foreach ($etiquetas as $etiqueta)
                        <td class="text-center py-2">{{ $etiqueta->id }}</td>
                        <td class="py-2 px-2">{{ $etiqueta->nombre }}</td>
                        <td class="py-2 px-2">{{ $etiqueta->descripcion }}</td>
                        <td>
                            <div class="flex justify-center items-center space-x-1">
                                <a href="{{ route('etiquetas.edit',$etiqueta->id) }}" >
                                    <button class="hover:cursor-pointer text-xs border border-green-950 text-green-900 bg-green-200 px-2 py-1 rounded-lg">
                                        <i class="fa-solid fa-pen-to-square"></i> Editar
                                    </button>
                                </a>
                                <div x-data="{ modalDelete: false }">
                                    {{-- Diálogo que solicita confirmar antes de eliminar. --}}
                                    <div x-show="modalDelete" class="fixed inset-0 bg-gray-500/50 z-999 border-2 flex items-center justify-center">
                                        <div class="bg-white min-w-sm max-w-sm rounded-t-xl" x-on:click.away="modalDelete = false" x-show="modalDelete" x-transition>
                                            <h1 class="bg-red-900 text-white px-2 py-1 rounded-t-xl">
                                                <i class="fa-solid fa-circle-question"></i> Confirmar acción
                                            </h1>
                                            <div class="p-3 text-sm">
                                                ¿Esta seguro de eliminar la etiqueta: <span class="font-extrabold">{{ $etiqueta->nombre }}</span>?, recuerda que esta acción es irreversible
                                            </div>
                                            <div class="px-2 py-3 flex justify-end space-x-2 bg-gray-100">
                                                <button type="button" x-on:click="modalDelete = false" class="text-sm bg-gray-300 px-3 py-1 rounded-lg">
                                                    <i class="fa-solid fa-xmark"></i> Cancelar
                                                </button>
                                                {{-- Solicitud DELETE protegida con CSRF y método HTTP de Laravel. --}}
                                                <form action="{{ route('etiquetas.destroy',$etiqueta->id) }}" method="POST">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="text-sm bg-red-800 text-white px-3 py-1 rounded-lg">
                                                        <i class="fa-solid fa-trash"></i> Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <button x-on:click="modalDelete = true" class="hover:cursor-pointer text-xs border border-red-950 text-red-900 bg-red-200 px-2 py-1 rounded-lg">
                                        <i class="fa-solid fa-trash-can"></i> Eliminar
                                    </button>
                                <div>
                            </div>
                        </td>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection