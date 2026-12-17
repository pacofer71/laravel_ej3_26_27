<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $posts=Post::with('categoria')->orderBy('id', 'desc')->get();
            return view('posts.inicio', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias=Categoria::select('id', 'nombre')->orderBy('nombre')->get();
        return view('posts.crear', compact('categorias'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos=$request->validate(self::rules());
        $datos['imagen']=$request->imagen?->store('imagenes') ?? '/imagenes/noimage.jpg';
        Post::create($datos);
        return redirect()->route('posts.index')->with('mensaje', 'Se guardó el Post');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }

    private static function rules(?int $id=null): array{
        return [
            'titulo'=>['required', 'string', 'min:3', 'max:60', 'unique:posts,titulo,'.$id],
            'contenido'=>['required', 'string', 'min:10', 'max:250'],
            'estado'=>['required', 'in:Publicado,Borrador'],
            'imagen'=>['nullable', 'image', 'max:2048'],
            'categoria_id'=>['required', 'exists:categorias,id']
        ];
    }
}
