<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('categorias.index', compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categorias.crear');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(self::rules());
        Categoria::create($request->all());

        return redirect()->route('categorias.index')->with('mensaje', 'Categoria añadida');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        return view('categorias.editar', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $request->validate(self::rules($categoria->id));
        $categoria->update($request->all());
        return redirect()->route('categorias.index')->with('mensaje', 'Categoria Editada');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('categorias.index')->with('mensaje', 'Categoria Eliminada');

    }

    private static function rules(?int $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'min:3', 'max:40', 'unique:categorias,nombre,'.$id],
            'color' => ['required', 'color'],
        ];
    }
}
