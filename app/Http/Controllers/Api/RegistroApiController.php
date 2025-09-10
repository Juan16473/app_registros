<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Animal;
use App\Models\Registro;

class RegistroApiController extends Controller
{
    public function store(Request $request, $animalId)
    {
        $animal = Animal::find($animalId);
        if (!$animal) return response()->json(['message' => 'Animal no encontrado'], 404);

        $data = $request->validate([
            'fecha' => 'required|date',
            'peso' => 'required|numeric',
            'estado' => 'required|string',
            'observaciones' => 'nullable|string',
        ]);

        $registro = $animal->registros()->create($data);

        // (opcional) actualizar peso/estado actual del animal
        $animal->update([
            'peso' => $data['peso'],
            'estado' => $data['estado'],
        ]);

        return response()->json(['message' => 'Registro creado', 'registro' => $registro], 201);
    }

    public function index($animalId)
    {
        $animal = Animal::with('registros')->find($animalId);
        if (!$animal) return response()->json(['message' => 'Animal no encontrado'], 404);
        return response()->json($animal->registros, 200);
    }
}
