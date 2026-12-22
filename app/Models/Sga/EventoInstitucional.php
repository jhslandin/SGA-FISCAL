<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class EventoInstitucional extends Model
{
    protected $table = 'eventos_institucionales';
    public $timestamps = false;

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'fecha_inicio', 'fecha_fin', 'lugar', 'estado',
    ];

    public function actividades()
    {
        return $this->hasMany(ActividadEvento::class, 'evento_id');
    }
}
