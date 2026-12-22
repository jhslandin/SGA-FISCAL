<?php

namespace App\Http\Controllers\Sga;

use App\Http\Controllers\Controller;
use App\Models\Sga\ActividadEvento;
use App\Models\Sga\EventoInstitucional;
use Illuminate\Http\Request;

class ActividadEventoController extends Controller
{
    public function index()
    {
        $registros = ActividadEvento::with('evento')->orderBy('fecha_limite')->orderBy('id')->get();
        return view('sga.actividades', ['registros' => $registros]);
    }

    public function create()
    {
        return view('sga.crud.actividades-form', ['registro' => new ActividadEvento(), 'eventos' => EventoInstitucional::orderBy('nombre')->get()]);
    }

    public function store(Request $request)
    {
        ActividadEvento::create($this->validar($request));
        return redirect()->route('sga-prototipo.actividades')->with('success', 'Actividad registrada correctamente.');
    }

    public function edit(int $actividad)
    {
        $actividad = ActividadEvento::findOrFail($actividad);
        return view('sga.crud.actividades-form', ['registro' => $actividad, 'eventos' => EventoInstitucional::orderBy('nombre')->get()]);
    }

    public function update(Request $request, int $actividad)
    {
        $actividad = ActividadEvento::findOrFail($actividad);
        $actividad->update($this->validar($request));
        return redirect()->route('sga-prototipo.actividades')->with('success', 'Actividad actualizada correctamente.');
    }

    public function destroy(int $actividad)
    {
        $actividad = ActividadEvento::findOrFail($actividad);
        $actividad->delete();
        return redirect()->route('sga-prototipo.actividades')->with('success', 'Actividad eliminada correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'evento_id' => ['nullable', 'integer', 'exists:eventos_institucionales,id'],
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:255'],
            'responsable' => ['required', 'string', 'max:100'],
            'fecha_limite' => ['required', 'date_format:Y-m-d'],
            'estado' => ['required', 'string', 'max:30'],
        ], [
            'required' => 'Complete el campo :attribute.',
            'max.string' => 'El campo :attribute admite hasta :max caracteres.',
            'date_format' => 'Ingrese un formato válido en :attribute.',
            'evento_id.exists' => 'El evento seleccionado no existe.',
        ]);
    }
}
