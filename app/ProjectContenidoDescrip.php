<?php

namespace App;

use App\Project;
use App\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;  
 

class ProjectContenidoDescrip extends Model
{ 

    protected $table = 'project_content_descrip'; 
    protected $fillable = ['content_id', 'descripcion' ];
    protected $dates = [ 'created_at', 'updated_at' ];


    public function proyecto()
    {
        return $this->hasOne(Project::class, 'project_id', 'project_id');
    } 
}
