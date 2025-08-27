<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NumerosController extends Controller
{
    public function index()
    {
        $numeros = [];

        for ($i = 0; $i < 20; $i++) {
            $numeros[] = rand(1, 70);
        }

        // a. Impares y múltiplos de 8
        $imparesMultiplos8 = collect($numeros)->filter(function ($n) {
            return $n % 2 !== 0 && $n % 8 === 0;
        })->count();

        // b. Promedio de pares
        $pares = collect($numeros)->filter(fn($n) => $n % 2 === 0);
        $promedioPares = $pares->count() > 0 ? $pares->avg() : 0;

        // c. Mayor múltiplo de 7
        $mayorMultiplo7 = collect($numeros)->filter(fn($n) => $n % 7 === 0)->max();

        // d. Cuántos 6, 11, 17
        $frecuencias = [
            6 => collect($numeros)->filter(fn($n) => $n === 6)->count(),
            11 => collect($numeros)->filter(fn($n) => $n === 11)->count(),
            17 => collect($numeros)->filter(fn($n) => $n === 17)->count(),
        ];

        return view('numeros', compact(
            'numeros',
            'imparesMultiplos8',
            'promedioPares',
            'mayorMultiplo7',
            'frecuencias'
        ));
    }
}
