<?php
namespace App\Http\Controllers;
use App\Models\Album; use App\Models\Artista; use Illuminate\Http\Request;
class AlbumController extends Controller {
 public function index(Request $r){$registros=Album::with('artista')->withCount('canciones')->when($r->buscar,function($q,$s){$q->where('nombre','like',"%$s%")->orWhereHas('artista',fn($a)=>$a->where('nombre','like',"%$s%"));})->orderBy('nombre')->paginate(10)->withQueryString();return view('albums.index',compact('registros'));}
 public function create(){return view('albums.create',['registro'=>new Album,'artistas'=>Artista::orderBy('nombre')->get()]);}
 public function store(Request $r){$d=$r->validate(['artista_id'=>'required|exists:artistas,id','nombre'=>'required|string|max:150','anio'=>'nullable|integer|min:1900|max:2100']);Album::create($d);return redirect()->route('albums.index')->with('ok','Álbum registrado.');}
 public function edit(Album $album){return view('albums.edit',['registro'=>$album,'artistas'=>Artista::orderBy('nombre')->get()]);}
 public function update(Request $r,Album $album){$d=$r->validate(['artista_id'=>'required|exists:artistas,id','nombre'=>'required|string|max:150','anio'=>'nullable|integer|min:1900|max:2100']);$album->update($d);return redirect()->route('albums.index')->with('ok','Álbum actualizado.');}
 public function destroy(Album $album){if($album->canciones()->exists()){return back()->with('error','No se puede eliminar: este álbum tiene canciones relacionadas.');}$album->delete();return redirect()->route('albums.index')->with('ok','Álbum eliminado.');}
}
