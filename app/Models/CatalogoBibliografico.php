<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CatalogoBibliografico extends Model {
 protected $table = 'catalogo_bibliografico';
 protected $primaryKey = 'id';
 public $timestamps = false;
 protected $fillable = ['codigo', 'titulo', 'autor', 'categoria', 'editorial', 'anio', 'cantidad', 'ubicacion'];
}
