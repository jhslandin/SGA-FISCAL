<?php

namespace App\Http\Controllers;

use App\Models\CasoEstudiantilDece;
use Illuminate\Http\Request;

class SeguimientoCasoDeceController extends Controller
{
    public function store(Request $request, $casoId)
    {
        $datos = $request->validate([
            'fecha_seguimiento' => 'required|date',
            'accion_realizada' => 'required|string',
            'estado_nuevo' => 'required|string|max:30',
            'observaciones' => 'nullable|string|max:255',
        ]);

        $caso = CasoEstudiantilDece::findOrFail($casoId);

        $caso->seguimientos()->create($datos);

        $caso->update([
            'estado' => $datos['estado_nuevo']
        ]);

        return redirect()->route('bienestar.casos.show', $casoId)
            ->with('success', 'Seguimiento registrado correctamente.');
    }
}