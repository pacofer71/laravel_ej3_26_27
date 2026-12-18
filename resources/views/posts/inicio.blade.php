@extends('plantillas.base')
@section('titulo')
    Posts
@endsection
@section('cabecera')
    Gestión de Posts
@endsection
@section('contenido')
    <!-- Cabecera -->
    <div class="w-1/2 mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-700">
                Publicaciones
            </h2>

            <a href="{{ route('posts.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
                <i class="fa-solid fa-plus mr-1"></i>
                Crear Post
            </a>
        </div>

        <!-- Grid de publicaciones -->
        <div class="grid grid-cols-1 gap-6">

            <!-- Card de ejemplo -->
            @foreach ($posts as $item)
                <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">

                    <!-- Imagen -->
                    <img src="{{ Storage::url($item->imagen) }}" alt="Programación informática"
                        class="w-full h-48 object-cover">

                    <div class="p-4">

                        <!-- Categoría y estado -->
                        <div class="flex justify-between items-center mb-3">

                            <span
                                class="bg-[{{ $item->categoria->color }}] text-white text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $item->categoria->nombre }}
                            </span>
                            <form action="{{ route('posts.cambiarestado', $item) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" @class([
                                    'text-xs font-semibold p-2 rounded-lg',
                                    'bg-green-100 text-green-700 hover:bg-green-300' =>
                                        $item->estado == 'Publicado',
                                    'bg-red-100 hover:bg-red-300 text-red-700' => $item->estado == 'Borrador',
                                ])>
                                    {{ $item->estado }}
                                </button>
                            </form>

                        </div>

                        <!-- Título -->
                        <h3 class="text-lg font-bold text-gray-800 mb-2">
                            {{ $item->titulo }}
                        </h3>

                        <!-- Contenido -->
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">
                            {{ $item->contenido }}
                        </p>

                        <!-- Fechas -->
                        <div class="border-t border-gray-100 pt-3 space-y-2 text-xs text-gray-500">

                            <p>
                                <i class="fa-regular fa-calendar-plus mr-2"></i>
                                <span class="font-semibold">Creado:</span>
                                {{ $item->created_at->diffForHumans() }}
                            </p>

                            <p>
                                <i class="fa-regular fa-calendar-check mr-2"></i>
                                <span class="font-semibold">Actualizado:</span>
                                {{ $item->updated_at->diffForHumans() }}
                            </p>

                        </div>

                        <!-- Acciones -->
                        <div class="flex justify-end gap-2 mt-4 pt-3 border-t border-gray-100">
                            <form action="{{ route('posts.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('posts.edit', $item) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm transition">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i>
                                    Editar
                                </a>

                                <button type="submit" onclick="return confirm('¿Borrar Post definitivamente?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm transition">
                                    <i class="fa-solid fa-trash mr-1"></i>
                                    Borrar
                                </button>
                            </form>
                        </div>

                    </div>

                </article>
            @endforeach

        </div>
    </div>
@endsection
@section('alertas')
    <x-mensajes />
@endsection
