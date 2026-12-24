<?php
namespace App\Http\Controllers;
use App\Models\CatalogoBibliografico;
class CatalogoBibliograficoController extends BibliotecaCrudController {
 protected string $model = CatalogoBibliografico::class;
 protected string $slug = 'catalogo';
 protected string $title = 'Catálogo bibliográfico';
 protected string $uniqueField = 'codigo';
 protected array $fields = [
'codigo' => ['Código', 'required|string|max:20', 'text', []],
'titulo' => ['Título', 'required|string|max:200', 'text', []],
'autor' => ['Autor', 'required|string|max:150', 'text', []],
'categoria' => ['Categoría', 'required|string|max:50', 'text', []],
'editorial' => ['Editorial', 'nullable|string|max:100', 'text', []],
'anio' => ['Año', 'nullable|integer|min:0|max:65535', 'number', []],
'cantidad' => ['Cantidad', 'required|integer|min:0|max:4294967295', 'number', []],
'ubicacion' => ['Ubicación', 'nullable|string|max:100', 'text', []]
 ];
}
