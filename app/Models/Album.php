<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Album extends Model {
    use HasFactory;
    protected $table = 'albums';
    protected $fillable = ['nombre', 'anio', 'artista_id'];
    public function artista(){ return $this->belongsTo(Artista::class); }
    public function canciones(){ return $this->hasMany(Cancion::class); }
}
