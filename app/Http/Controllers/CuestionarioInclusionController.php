<?php

namespace App\Http\Controllers;

use App\Models\CuestionarioInclusion;
use Illuminate\Http\Request;

class CuestionarioInclusionController extends Controller
{
    public function index()
    {
        $cuestionarios = collect();

        return view('Cuestionario_inclusión.index', compact('cuestionarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_estudiante' => 'required|integer',
            'id_usuario_aplica' => 'nullable|integer',
            'fecha_aplicacion' => 'required|date',
            'instrumento' => 'required|string|max:150',
            'respuestas' => 'nullable|string',
            'resultado' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        if (!empty($datos['respuestas'])) {
            json_decode($datos['respuestas']);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors([
                    'respuestas' => 'Las respuestas deben tener formato JSON válido.'
                ])->withInput();
            }

            $datos['respuestas'] = json_decode($datos['respuestas'], true);
        }

        CuestionarioInclusion::create($datos);

        return redirect()->route('bienestar.cuestionarios.index')
            ->with('success', 'Cuestionario registrado correctamente.');
    }
}