<?php

namespace App\Http\Controllers\Sga;

use App\Http\Controllers\Controller;
use App\Models\Sga\EventoInstitucional;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class EventoInstitucionalController extends Controller
{
    public function index()
    {
        $registros = EventoInstitucional::orderBy('fecha_inicio')->orderBy('codigo')->get();
        return view('sga.eventos', ['registros' => $registros]);
    }

    public function create()
    {
        return view('sga.crud.eventos-form', ['registro' => new EventoInstitucional()]);
    }

    public function store(Request $request)
    {
        EventoInstitucional::create($this->validar($request));
        return redirect()->route('sga-prototipo.eventos')->with('success', 'Evento registrado correctamente.');
    }

    public function edit(int $evento)
    {
        $evento = EventoInstitucional::findOrFail($evento);
        return view('sga.crud.eventos-form', ['registro' => $evento]);
    }

    public function update(Request $request, int $evento)
    {
        $evento = EventoInstitucional::findOrFail($evento);
        $evento->update($this->validar($request, $evento));
        return redirect()->route('sga-prototipo.eventos')->with('success', 'Evento actualizado correctamente.');
    }

    public function destroy(int $evento)
    {
        $evento = EventoInstitucional::findOrFail($evento);
        $evento->delete();
        return redirect()->route('sga-prototipo.eventos')->with('success', 'Evento eliminado correctamente.');
    }

    private function validar(Request $request, ?EventoInstitucional $evento = null): array
    {
        return $request->validate([
            'codigo' => ['required', 'string', 'max:10', $evento ? Rule::unique('eventos_institucionales', 'codigo')->ignore($evento->id) : Rule::unique('eventos_institucionales', 'codigo')],
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:255'],
            'fecha_inicio' => ['required', 'date_format:Y-m-d'],
            'fecha_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:fecha_inicio'],
            'lugar' => ['required', 'string', 'max:100'],
            'estado' => ['required', 'string', 'max:30'],
        ], [
            'required' => 'Complete el campo :attribute.',
            'max.string' => 'El campo :attribute admite hasta :max caracteres.',
            'date_format' => 'Ingrese un formato válido en :attribute.',
            'codigo.unique' => 'El código del evento ya está registrado.',
            'fecha_fin.after_or_equal' => 'La fecha de fin no puede ser anterior a la fecha de inicio.',
        ]);
    }
}
