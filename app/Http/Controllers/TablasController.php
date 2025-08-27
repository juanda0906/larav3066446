<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TablaController extends Controller
{
    public function index()
    {
        return view('tabla');
    }

    public function mostrar(Request $request)
    {
        $request->validate([
            'numero' => 'required|integer|between:1,10',
        ]);

        $numero = $request->input('numero');
        $tabla = [];

        for ($i = 1; $i <= 10; $i++) {
            $tabla[] = "$numero × $i = " . ($numero * $i);
        }

        return view('tabla', compact('numero', 'tabla'));
    }
}

