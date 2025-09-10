<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;
use Spatie\SimpleExcel\SimpleExcelWriter;

class AnimalController extends Controller
{
    /**
     * Listar animales
     */
    public function index()
    {
        $animales = Animal::all();
        return view('animales.index', compact('animales'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('animales.create');
    }

    /**
     * Guardar un nuevo animal
     */
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:animales,codigo|max:50',
            'raza' => 'required|string|max:100',
            'sexo' => 'required|in:macho,hembra',
            'peso' => 'required|numeric|min:0',
            'fecha_nacimiento' => 'required|date',
            'estado' => 'required|string|max:50', // validación añadida
        ]);

        Animal::create($request->only([
            'codigo',
            'raza',
            'sexo',
            'peso',
            'fecha_nacimiento',
            'estado',
        ]));

        return redirect()
            ->route('animales.index')
            ->with('success', 'Animal registrado correctamente ✅');
    }

    /**
     * Exportar animales a Excel
     */
    public function exportarExcel()
    {
        return SimpleExcelWriter::streamDownload('animales.xlsx')
            ->addHeader([
                'ID', 'Código', 'Raza', 'Sexo', 'Peso (kg)', 'Fecha Nacimiento', 'Estado'
            ])
            ->addRows(
                Animal::all()->map(function ($animal) {
                    return [
                        $animal->id,
                        $animal->codigo,
                        $animal->raza,
                        $animal->sexo,
                        $animal->peso,
                        optional($animal->fecha_nacimiento)->format('Y-m-d'),
                        $animal->estado,
                    ];
                })
            );
    }
}
