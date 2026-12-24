<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RecursoDigital extends Model {
 protected $table = 'recursos_digitales';
 protected $primaryKey = 'id';
 public $timestamps = false;
 protected $fillable = ['codigo', 'titulo', 'tipo', 'area', 'enlace', 'descripcion', 'estado'];
}
