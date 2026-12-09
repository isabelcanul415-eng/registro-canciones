<?php
namespace App\Http\Controllers;
use App\Models\Artista;
use Illuminate\Http\Request;
class ArtistaController extends Controller {
 public function index(Request $request){
  $registros=Artista::withCount(['albums','canciones'])->when($request->buscar,function($q,$s){$q->where('nombre','like',"%$s%")->orWhere('genero_musical','like',"%$s%");})->orderBy('nombre')->paginate(10)->withQueryString();
  return view('artistas.index',compact('registros'));
 }
 public function create(){return view('artistas.create',['registro'=>new Artista]);}
 public function store(Request $r){$d=$r->validate(['nombre'=>'required|string|max:150','genero_musical'=>'nullable|string|max:100']);Artista::create($d);return redirect()->route('artistas.index')->with('ok','Artista registrado correctamente.');}
 public function edit(Artista $artista){return view('artistas.edit',['registro'=>$artista]);}
 public function update(Request $r,Artista $artista){$d=$r->validate(['nombre'=>'required|string|max:150','genero_musical'=>'nullable|string|max:100']);$artista->update($d);return redirect()->route('artistas.index')->with('ok','Artista actualizado correctamente.');}
 public function destroy(Artista $artista){if($artista->albums()->exists()||$artista->canciones()->exists()){return back()->with('error','No se puede eliminar: primero elimina o reasigna sus álbumes y canciones.');}$artista->delete();return redirect()->route('artistas.index')->with('ok','Artista eliminado.');}
}
