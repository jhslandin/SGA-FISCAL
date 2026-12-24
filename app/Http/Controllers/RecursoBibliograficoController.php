<?php
namespace App\Http\Controllers;
use App\Models\RecursoBibliografico;
class RecursoBibliograficoController extends BibliotecaCrudController {
 protected string $model = RecursoBibliografico::class;
 protected string $slug = 'bibliograficos';
 protected string $title = 'Recursos bibliográficos';
 protected string $uniqueField = 'codigo_inventario';
 protected array $fields = [
'titulo' => ['Título', 'required|string|max:200', 'text', []],
'autor' => ['Autor', 'nullable|string|max:150', 'text', []],
'editorial' => ['Editorial', 'nullable|string|max:120', 'text', []],
'anio_publicacion' => ['Año de publicación', 'nullable|integer|min:1901|max:2155', 'number', []],
'tipo' => ['Tipo', 'required|in:Libro fisico,Recurso digital,Guia,PDF,Enlace', 'select', ['Libro fisico', 'Recurso digital', 'Guia', 'PDF', 'Enlace']],
'codigo_inventario' => ['Código de inventario', 'nullable|string|max:50', 'text', []],
'ubicacion_estante' => ['Estante', 'nullable|string|max:100', 'text', []],
'cantidad_total' => ['Cantidad total', 'required|integer|min:0|max:4294967295', 'number', []],
'cantidad_disponible' => ['Cantidad disponible', 'required|integer|min:0|lte:cantidad_total', 'number', []],
'url_recurso' => ['URL', 'nullable|url:http,https|max:500', 'url', []],
'estado' => ['Estado', 'required|in:Disponible,Prestado,No disponible', 'select', ['Disponible', 'Prestado', 'No disponible']]
 ];
}
