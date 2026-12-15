@extends('plantillas.base')
@section('titulo')
Inicio
@endsection
@section('cabecera')
Inicio
@endsection
@section('contenido')
<div class="w-full flex gap-4 justify-evenly mt-4">
    <a href="{{ route('posts.index') }}" class="block text-white font-semibold bg-green-500 hover:bg-green-700 p-2 rounded-xl">
        <i class="fa-solid fa-gears mr-1"></i>Gestionar Posts
    </a>
    <a href="{{ route('categorias.index') }}" class="block text-white font-semibold bg-blue-500 hover:bg-blue-700 p-2 rounded-xl">
       <i class="fa-solid fa-gears mr-1"></i> Gestionar Categorias
    </a>
</div>
@endsection