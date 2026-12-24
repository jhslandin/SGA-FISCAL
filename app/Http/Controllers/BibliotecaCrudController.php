<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
abstract class BibliotecaCrudController extends Controller {
 protected string $model;
 protected string $slug;
 protected string $title;
 protected string $uniqueField;
 protected array $fields;
 protected function meta(): array { return ['slug'=>$this->slug,'title'=>$this->title,'fields'=>$this->fields]; }
 protected function record($id) { return ($this->model)::findOrFail($id); }
 protected function validated(Request $request, $record=null): array {
  $rules=[];
  foreach($this->fields as $key=>$field) $rules[$key]=explode('|',$field[1]);
  $unique=Rule::unique((new $this->model)->getTable(),$this->uniqueField);
  if($record) $unique->ignore($record->getKey(),$record->getKeyName());
  $rules[$this->uniqueField][]=$unique;
  return $request->validate($rules,[],array_map(fn($f)=>$f[0],$this->fields));
 }
 public function index(Request $request) {
  $q=$request->validate(['q'=>'nullable|string|max:200'])['q']??'';
  $rows=($this->model)::query()->when($q!=='',fn($query)=>$query->where('titulo','like','%'.$q.'%'))->orderBy('titulo')->paginate(10)->withQueryString();
  return view('biblioteca.listado',$this->meta()+compact('rows','q'));
 }
 public function create(){return view('biblioteca.formulario',$this->meta()+['record'=>null]);}
 public function store(Request $request){($this->model)::create($this->validated($request));return $this->backToList('Registro creado.');}
 public function show($id){return view('biblioteca.detalle',$this->meta()+['record'=>$this->record($id)]);}
 public function edit($id){return view('biblioteca.formulario',$this->meta()+['record'=>$this->record($id)]);}
 public function update(Request $request,$id){$record=$this->record($id);$record->update($this->validated($request,$record));return $this->backToList('Registro actualizado.');}
 public function destroy($id){$this->record($id)->delete();return $this->backToList('Registro eliminado.');}
 protected function backToList($message){return redirect()->route('biblioteca.'.$this->slug.'.index')->with('success',$message);}
}
