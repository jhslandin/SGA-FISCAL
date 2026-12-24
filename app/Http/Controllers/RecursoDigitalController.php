<?php
namespace App\Http\Controllers;
use App\Models\RecursoDigital;
class RecursoDigitalController extends BibliotecaCrudController {
 protected string $model = RecursoDigital::class;
 protected string $slug = 'digitales';
 protected string $title = 'Recursos digitales';
 protected string $uniqueField = 'codigo';
 protected array $fields = [
'codigo' => ['Código', 'required|string|max:20', 'text', []],
'titulo' => ['Título', 'required|string|max:200', 'text', []],
'tipo' => ['Tipo', 'required|string|max:50', 'text', []],
'area' => ['Área', 'required|string|max:100', 'text', []],
'enlace' => ['Enlace', 'required|url:http,https|max:2048', 'url', []],
'descripcion' => ['Descripción', 'nullable|string|max:65535', 'textarea', []],
'estado' => ['Estado', 'required|in:Publicado,Borrador', 'select', ['Publicado', 'Borrador']]
 ];
}
