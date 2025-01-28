<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id', 'supplier_num', 'name', 'cif','forma_pago','contact_email', 'contact_person', 'telephone','cp','poblacion','provincia'
    ];
    public function typologies()
    {
        return $this->belongsToMany(Typology::class, 'typology_supplier');
    }

    public function project_contenido()
    {
        return $this->belongsToMany(Typology::class, 'project_content_supplier');
    }
 

    public function tipo_subpartida()
    {
        return $this->hasOne(TipoContenido::class, 'id', 'tipo');
    }
}
