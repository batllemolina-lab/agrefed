<?php

namespace App;

use App\Project;
use Illuminate\Database\Eloquent\Model;  


class ProjectBalance extends Model
{ 

    protected $table = 'project_balance';  

protected $casts = [  
'serialize_data' => 'array' 
];
    protected $dates = [
        'created_at',
        'updated_at' 
    ];

    protected $appends = ['valores_actividad']; 

    public function getValoresActividadAttribute() { 
        return array_get($this->serialize_data, 'valores_actividad', []); 
    }

    public function proyecto()
    {
        return $this->belongsTo(Project::class,'project_id','project_id');
    }
    
    
    public function contenido()
    { 
        return $this->belongsTo(ProjectContenido::class,'id','project_contenido_id');
    }
    
    
        public function data_actividad()
        {
            return json_decode($this->serialize_data,true);
        }

}
