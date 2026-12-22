<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class HorarioClase extends Model
{
    protected $table = 'cu20_horario_clases';
    public $timestamps = false;

    protected $fillable = [
        'horario_lectivo', 'hora_inicio', 'hora_fin', 'lunes', 'martes', 'miercoles', 'jueves', 'viernes',
    ];
}
