<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoCasoDece extends Model
{
    protected $table = 'seguimiento_caso_dece';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'caso_id',
        'fecha_seguimiento',
        'accion_realizada',
        'estado_nuevo',
        'observaciones'
    ];

    public function caso()
    {
        return $this->belongsTo(
            CasoEstudiantilDece::class,
            'caso_id',
            'id'
        );
    }
}
