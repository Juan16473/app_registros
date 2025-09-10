<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Animal;

class AnimalApiController extends Controller
{
    public function index()
    {
        return response()->json(Animal::with('registros')->get(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo' => 'required|unique:animals',
            'raza' => 'required|string',
            'sexo' => 'nullable|in:Macho,Hembra,macho,hembra',
            'peso' => 'nullable|numeric',
            'fecha_nacimiento' => 'nullable|date',
            'estado' => 'nullable|string',
        ]);

        $animal = Animal::create($data);
        return response()->json(['message' => 'Animal creado', 'animal' => $animal], 201);
    }

    public function show($id)
    {
        $animal = Animal::with('registros')->find($id);
        if (!$animal) return response()->json(['message' => 'No encontrado'], 404);
        return response()->json($animal, 200);
    }

    public function update(Request $request, $id)
    {
        $animal = Animal::find($id);
        if (!$animal) return response()->json(['message' => 'No encontrado'], 404);

        $data = $request->validate([
            'raza' => 'sometimes|string',
            'sexo' => 'sometimes|in:Macho,Hembra,macho,hembra',
            'peso' => 'sometimes|numeric',
            'fecha_nacimiento' => 'sometimes|date',
            'estado' => 'sometimes|string',
        ]);

        $animal->update($data);
        return response()->json(['message' => 'Animal actualizado', 'animal' => $animal], 200);
    }

    public function destroy($id)
    {
        $animal = Animal::find($id);
        if (!$animal) return response()->json(['message' => 'No encontrado'], 404);
        $animal->delete();
        return response()->json(['message' => 'Animal eliminado'], 200);
    }
}
