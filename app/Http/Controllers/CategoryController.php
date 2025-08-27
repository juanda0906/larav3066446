<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // Mostrar formulario
    public function create()
    {
        return view('categories.create');
    }

    // Guardar categoría en la BD
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3'
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->save();

        return redirect()->back()->with('success', 'Categoría guardada correctamente!');
    }

    // Mostrar todas las categorías
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }
}
