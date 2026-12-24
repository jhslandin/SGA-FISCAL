<?php

namespace App\Http\Controllers;

use App\Models\CasoEstudiantilDece;
use Illuminate\Http\Request;

class CasoEstudiantilDeceController extends Controller
{
    public function index()
    {
        $casos = collect();

        return view('Caso_estudiantil_dece.index', compact('casos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo' => 'required|string|max:10',
            'estudiante_id' => 'required|integer',
            'tipo_caso' => 'required|string|max:50',
            'descripcion' => 'required|string',
            'fecha_registro' => 'required|date',
            'estado' => 'required|string|max:30',
        ]);

        CasoEstudiantilDece::create($datos);

        return redirect()->route('bienestar.casos.index')
            ->with('success', 'Caso registrado correctamente.');
    }

    public function show($id)
    {
        $casoId = $id;
        $seguimientos = collect();

        return view('Seguimiento_caso_dece.index', compact(
            'seguimientos',
            'casoId'
        ));
    }
}