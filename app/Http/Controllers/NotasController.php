<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotasController extends Controller
{
    public function index(Request $request)
    {
        // Reinicia intentos si se entra por GET
        session()->forget('intentos');
        return view('notas');
    }

    public function verificar(Request $request)
    {
        $request->validate([
            'notas.*' => 'required|numeric|between:0,5',
        ]);

        $notas = $request->input('notas');
        $promedio = array_sum($notas) / count($notas);

        // Llevar control de intentos
        $intentos = session('intentos', 0) + 1;
        session(['intentos' => $intentos]);

        if ($promedio >= 3) {
            $mensaje = "Aprobaste con promedio: $promedio en $intentos intento(s)";
            session()->forget('intentos'); // Reset para el próximo intento
            return view('notas', compact('mensaje', 'promedio'));
        } else {
            $mensaje = "No aprobaste. Promedio: $promedio. Intento #$intentos";
            return view('notas', compact('mensaje'));
        }
    }
}

