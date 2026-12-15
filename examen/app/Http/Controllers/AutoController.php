<?php

namespace App\Http\Controllers;

use App\Models\Auto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AutoController extends Controller
{
    private function reglas(?Auto $auto = null): array
    {
        return [
            'codigo' => ['required', 'string', 'max:30', Rule::unique('autos', 'codigo')->ignore($auto?->id)],
            'marca' => ['required', 'string', 'max:80'],
            'modelo' => ['required', 'string', 'max:100'],
            'anio' => ['required', 'integer', 'between:1886,2023'],
            'precio' => ['required', 'numeric', 'between:0,999999.99'],
            'trasmision' => ['required', Rule::in(['manual', 'automatico'])],
            'estado' => ['required', Rule::in(['disponible', 'vendido'])],
        ];
    }

    public function index()
    {
        $autos = Auto::orderBy('id')->get();

        return view('autos.index', compact('autos'));
    }

    public function create()
    {
        return view('autos.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas());

        Auto::create($datos);

        return redirect()->route('autos.index')->with('success', 'Auto creado correctamente.');
    }
}