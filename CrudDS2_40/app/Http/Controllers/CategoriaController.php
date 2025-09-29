<?php
namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // Listar categorias
    public function index()
    {
        $categorias = Categoria::all();
        return view('categorias.index', compact('categorias'));
    }

    // Formulário de criação
    public function create()
    {
        return view('categorias.create');
    }

    // Salvar nova categoria
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        Categoria::create($request->all());
        return redirect()->route('categorias.index');
    }

    // Mostrar uma categoria (opcional)
    public function show(Categoria $categoria)
    {
        return view('categorias.show', compact('categoria'));
    }

    // Formulário de edição
    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    // Atualizar categoria
    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $categoria->update($request->all());
        return redirect()->route('categorias.index');
    }

    // Excluir categoria
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('categorias.index');
    }
}

