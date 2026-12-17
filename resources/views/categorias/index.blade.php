@extends('plantillas.base')
@section('titulo')
    Categorias
@endsection
@section('cabecera')
    Gestión de Categorías
@endsection
@section('contenido')
    <!-- Cabecera -->
    <div class="flex justify-between items-center mb-5">
        <h2 class="text-xl font-bold text-gray-700">
            Categorías
        </h2>

        <a href="{{ route('categorias.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            <i class="fa-solid fa-plus mr-1"></i>
            Nueva categoría
        </a>
    </div>

    <!-- Tabla -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="text-xs uppercase bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3">Color</th>
                    <th class="px-4 py-3">Fechas</th>
                    <th class="px-4 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($categorias as $item)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="px-4 py-4 font-medium text-gray-900">
                            {{ $item->id }}
                        </td>

                        <td class="px-4 py-4 font-semibold text-gray-800">
                            {{ $item->nombre }}
                        </td>

                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-gray-700">
                                    {{ $item->color }}
                                </span>

                                <span class="w-7 h-7 rounded-md border border-gray-300"
                                    style="background-color: {{ $item->color }};">
                                </span>
                            </div>
                        </td>

                        <td class="px-4 py-4">
                            <div class="text-xs space-y-1">
                                <p>
                                    <i class="fa-regular fa-calendar-plus mr-1"></i>
                                    <span class="font-medium">Creado:</span>
                                    {{ $item->created_at->format('d/m/Y') }}
                                </p>
                                <p>
                                    <i class="fa-regular fa-calendar-check mr-1"></i>
                                    <span class="font-medium">Actualizado:</span>
                                    {{ $item->updated_at->format('d/m/Y') }}
                                </p>
                            </div>
                        </td>

                        <td class="px-4 py-4">
                            <div class="flex justify-center gap-3">
                                <form action="{{ route('categorias.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('categorias.edit', $item) }}" title="Editar" class="text-blue-600 hover:text-blue-800">
                                        <i class="fa-solid fa-pen-to-square text-lg"></i>
                                    </a>

                                    <button type="submit" title="Eliminar" class="text-red-600 hover:text-red-800">
                                        <i class="fa-solid fa-trash text-lg"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>
@endsection
@section('alertas')
<x-mensajes />
@endsection
