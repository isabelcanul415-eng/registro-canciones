<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Cancion extends Model {
    use HasFactory;
    protected $table = 'canciones';
    protected $fillable = ['titulo', 'genero', 'artista_id', 'album_id', 'artista', 'album'];
    public function artista(){ return $this->belongsTo(Artista::class); }
    public function album(){ return $this->belongsTo(Album::class); }
}
