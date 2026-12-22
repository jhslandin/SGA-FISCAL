<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class ActividadEvento extends Model
{
    protected $table = 'actividades_evento';
    public $timestamps = false;

    protected $fillable = [
        'evento_id', 'nombre', 'descripcion', 'responsable', 'fecha_limite', 'estado',
    ];

    public function evento()
    {
        return $this->belongsTo(EventoInstitucional::class, 'evento_id');
    }
}
