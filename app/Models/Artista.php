<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Artista extends Model {
    use HasFactory;
    protected $table = 'artistas';
    protected $fillable = ['nombre', 'genero_musical'];
    public function canciones(){ return $this->hasMany(Cancion::class); }
    public function albums(){ return $this->hasMany(Album::class); }
}
