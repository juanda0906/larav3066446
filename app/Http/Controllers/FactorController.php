<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FactorController extends Controller
{
    public function index()
    {
        return view('factorial');
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'number' => 'required|integer|min:1|max:10',
        ]);

        $number = $request->input('number');
        $factorial = 1;
        $operacion = '';

        for ($i = 1; $i <= $number; $i++) {
            $factorial *= $i;
            $operacion .= $i . ($i < $number ? ' × ' : '');
        }

        return view('factorial', compact('number', 'factorial', 'operacion'));
    }
}
