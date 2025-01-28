<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UploadExcel extends Model
{
    protected $table = 'historico_uploadexcel';
    public $timestamps = false;

protected $fillale = ['project_id','upload_by','upload_at'];

public function projects()
{
    return $this->hasMany(Project::class,'project_id','project_id');
}  

public function subido_por()
{
    return $this->hasMany(User::class,'id','upload_by');
}


}
