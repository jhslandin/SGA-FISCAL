<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RecursoBibliografico extends Model {
 protected $table = 'recurso_bibliografico';
 protected $primaryKey = 'id_recurso';
 public $timestamps = false;
 protected $fillable = ['titulo', 'autor', 'editorial', 'anio_publicacion', 'tipo', 'codigo_inventario', 'ubicacion_estante', 'cantidad_total', 'cantidad_disponible', 'url_recurso', 'estado'];
}
