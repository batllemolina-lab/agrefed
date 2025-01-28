<?php

namespace App;

use App\Project;
use Illuminate\Database\Eloquent\Model;  


class ProjectAttribute extends Model
{ 

    protected $table = 'project_attributes';  
 
    protected $dates = [
        'created_at',
        'updated_at' 
    ];
 
    public function proyecto()
    {
        return $this->belongsTo(Project::class,'project_id','project_id');
    }
    
     

}
