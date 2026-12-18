@extends('plantillas.base')
@section('titulo')
    Editar Post
@endsection
@section('cabecera')
    Editar Post
@endsection
@section('contenido')
    <div class="w-1/2 mx-auto">
        <form action="{{ route('posts.update', $post) }}" method="POST" class="bg-white p-6 rounded-lg shadow-md space-y-5"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Título -->
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fa-solid fa-heading mr-2"></i>Título
                </label>
                <input type="text" id="titulo" name="titulo" value="{{ @old('titulo', $post->titulo) }}"
                    class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <x-error nomError="titulo" />
            </div>

            <!-- Contenido -->
            <div>
                <label for="contenido" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fa-solid fa-align-left mr-2"></i>Contenido
                </label>
                <textarea id="contenido" name="contenido" rows="5"
                    class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ @old('contenido', $post->contenido) }}</textarea>
                <x-error nomError="contenido" />
            </div>

            <!-- Categoría -->
            <div>
                <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fa-solid fa-tags mr-2"></i>Categoría
                </label>
                <select id="categoria_id" name="categoria_id"
                    class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option>__ Elije una categoria __</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(@old('categoria_id', $post->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                <x-error nomError="categoria_id" />
            </div>

            <!-- Estado -->
            <div>
                <span class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fa-solid fa-toggle-on mr-2"></i>Estado
                </span>

                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2 text-gray-700">
                        <input type="radio" name="estado" value="Publicado" class="w-4 h-4 text-blue-600"
                            @checked(@old('estado', $post->estado) == 'Publicado') />
                        Publicado
                    </label>

                    <label class="flex items-center gap-2 text-gray-700">
                        <input type="radio" name="estado" value="Borrador" class="w-4 h-4 text-blue-600"
                            @checked(@old('estado', $post->estado) == 'Borrador') />
                        Borrador
                    </label>
                </div>
            </div>
            <x-error nomError="estado" />
            <!-- Imagenes -->
            <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fa-solid fa-image mr-2"></i>Imagen
            </label>
            <div class="w-full h-96 relative p-1 bg-blue-100 rounded-lg">
                <input type="file" name="imagen" id="cimagen" accept="image/*" class="hidden" />
                <label for="cimagen" class="text-white bg-black p-2 rounded-lg absolute right-2 bottom-2">
                    Subir Imagen
                </label>
                <img src="{{ Storage::url($post->imagen) }}" id="preview" class="w-full h-full object-cover object-center" />
            </div>
            <x-error nomError="imagen" />

            <!-- Botones -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">

                <a href="{{ route('posts.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition">
                    <i class="fa-solid fa-xmark mr-1"></i> Cancelar
                </a>

                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Enviar
                </button>

            </div>

        </form>
    </div>
    <script>
        const input = document.getElementById('cimagen'); // id del input file
        const preview = document.getElementById('preview'); //id del <image>

        input.addEventListener('change', function() {
            const reader = new FileReader();

            reader.onload = function() {
                preview.src = reader.result;
            };

            reader.readAsDataURL(input.files[0]);
        });
    </script>
@endsection
