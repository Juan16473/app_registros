<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Filtros
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $razaFiltro = $request->input('raza');

        $query = Animal::query();

        // Filtro por fechas
        if ($fechaInicio && $fechaFin) {
            $query->whereBetween('created_at', [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59']);
        }

        // Filtro por raza
        if ($razaFiltro) {
            $query->where('raza', $razaFiltro);
        }

        // Estadísticas generales
        $total = $query->count();
        $machos = (clone $query)->where('sexo', 'macho')->count();
        $hembras = (clone $query)->where('sexo', 'hembra')->count();
        $promedioPeso = $query->avg('peso');

        // Gráfico Machos vs Hembras
        $labels = ['Machos', 'Hembras'];
        $data = [$machos, $hembras];

        // Gráfico Peso promedio por raza
        $pesoPorRaza = $query->select('raza', DB::raw('AVG(peso) as promedio'))
            ->groupBy('raza')
            ->get();

        $razas = $pesoPorRaza->pluck('raza');
        $pesos = $pesoPorRaza->pluck('promedio');

        // Todas las razas disponibles (para el select)
        $todasLasRazas = Animal::select('raza')->distinct()->pluck('raza');

        return view('dashboard.index', compact(
            'total',
            'machos',
            'hembras',
            'promedioPeso',
            'labels',
            'data',
            'razas',
            'pesos',
            'fechaInicio',
            'fechaFin',
            'razaFiltro',
            'todasLasRazas'
        ));
    }
}
