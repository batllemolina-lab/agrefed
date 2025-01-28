<?php

namespace App;

use Illuminate\Database\Eloquent\Model; 

class TipoContenido extends Model
{ 
protected $table = "tipo_subpartida";
    protected $fillable = [
        'id', 'name'
    ];
    public function contenido()
    {
        return $this->belongsToMany(ProjectContenido::class, 'tipo_id');
    }
 
}
