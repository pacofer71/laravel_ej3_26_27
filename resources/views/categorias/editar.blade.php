@extends('plantillas.base')
@section('titulo')
    Editar Categoria
@endsection
@section('cabecera')
    Editar Categoría
@endsection
@section('contenido')
    <form action="{{ route('categorias.update', $categoria) }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-5">
        @csrf
        @method('PUT')
        <!-- Nombre -->
        <div>
            <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fa-solid fa-tag mr-1"></i>
                Nombre
            </label>

            <input 
                type="text" 
                id="nombre" 
                name="nombre" 
                placeholder="Introduce el nombre de la categoría"
                value="{{ @old('nombre', $categoria->nombre) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                          focus:outline-none focus:ring-2 focus:ring-blue-500
                          focus:border-blue-500">
            <x-error nomError="nombre" />
        </div>

        <!-- Color -->
        <div>
            <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fa-solid fa-palette mr-1"></i>
                Color
            </label>

            <input 
                type="color" 
                id="color" 
                name="color"
                value="{{ @old('color', $categoria->color) }}"
                class="w-16 h-10 border border-gray-300 rounded-lg
                          cursor-pointer p-1">
            <x-error nomError="color" />

            <p class="text-xs text-gray-500 mt-1">
                Selecciona el color que identificará esta categoría.
            </p>
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-3 pt-3 border-t">

            <a href="{{ route('categorias.index') }}"
                class="px-4 py-2 rounded-lg border border-gray-300
                      text-gray-600 hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark mr-1"></i>
                Cancelar
            </a>

            <button type="submit"
                class="px-4 py-2 rounded-lg bg-blue-600
                           text-white hover:bg-blue-700 transition">
                <i class="fa-solid fa-plus mr-1"></i>
                Editar
            </button>

        </div>

    </form>
@endsection
