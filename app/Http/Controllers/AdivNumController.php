<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdivNumController extends Controller
{
    public function index()
    {
        // Genera el número aleatorio una sola vez por sesión
        if (!session()->has('numero_secreto')) {
            session(['numero_secreto' => rand(1, 70), 'intentos' => 0]);
        }

        return view('adivinar');
    }

    public function verificar(Request $request)
    {
        $request->validate([
            'numero' => 'required|integer|between:1,70',
        ]);

        $usuario = (int) $request->input('numero');
        $secreto = session('numero_secreto');
        $intentos = session('intentos', 0) + 1;

        session(['intentos' => $intentos]);

        if ($usuario < $secreto) {
            $mensaje = "El número secreto es mayor que $usuario.";
        } elseif ($usuario > $secreto) {
            $mensaje = "El número secreto es menor que $usuario.";
        } else {
            $mensaje = "¡Correcto! El número era $secreto. Lo adivinaste en $intentos intento(s).";
            session()->forget(['numero_secreto', 'intentos']); // reinicia el juego
        }

        return view('adivinar', compact('mensaje', 'usuario'));
    }
}
