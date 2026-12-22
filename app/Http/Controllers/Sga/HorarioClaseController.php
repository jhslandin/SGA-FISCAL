<?php

namespace App\Http\Controllers\Sga;

use App\Http\Controllers\Controller;
use App\Models\Sga\HorarioClase;
use Illuminate\Http\Request;

class HorarioClaseController extends Controller
{
    public function index()
    {
        $registros = HorarioClase::orderBy('horario_lectivo')->orderBy('hora_inicio')->get();
        return view('sga.horarios', ['registros' => $registros]);
    }

    public function create()
    {
        return view('sga.crud.horarios-form', ['registro' => new HorarioClase()]);
    }

    public function store(Request $request)
    {
        HorarioClase::create($this->validar($request));
        return redirect()->route('sga-prototipo.horarios')->with('success', 'Horario registrado correctamente.');
    }

    public function edit(int $horario)
    {
        $horario = HorarioClase::findOrFail($horario);
        return view('sga.crud.horarios-form', ['registro' => $horario]);
    }

    public function update(Request $request, int $horario)
    {
        $horario = HorarioClase::findOrFail($horario);
        $horario->update($this->validar($request));
        return redirect()->route('sga-prototipo.horarios')->with('success', 'Horario actualizado correctamente.');
    }

    public function destroy(int $horario)
    {
        $horario = HorarioClase::findOrFail($horario);
        $horario->delete();
        return redirect()->route('sga-prototipo.horarios')->with('success', 'Horario eliminado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'horario_lectivo' => ['required', 'string', 'max:100'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'lunes' => ['required', 'string', 'max:100'],
            'martes' => ['required', 'string', 'max:100'],
            'miercoles' => ['required', 'string', 'max:100'],
            'jueves' => ['required', 'string', 'max:100'],
            'viernes' => ['required', 'string', 'max:100'],
        ], [
            'required' => 'Complete el campo :attribute.',
            'max.string' => 'El campo :attribute admite hasta :max caracteres.',
            'date_format' => 'Ingrese un formato válido en :attribute.',
            'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);
    }
}
