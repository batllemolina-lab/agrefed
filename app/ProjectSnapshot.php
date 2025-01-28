<?php

namespace App;

use App\Project;
use Illuminate\Database\Eloquent\Model;  


class ProjectSnapshot extends Model
{ 

    protected $table = 'project_snapshot'; 
    protected $dates = [
        'created_at',
        'updated_at' 
    ];


    public function proyecto()
    {
        return $this->belongsTo(Project::class,'project_id','project_id');
    }

 
 

}
